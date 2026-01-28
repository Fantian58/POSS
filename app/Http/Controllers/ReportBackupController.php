<?php

namespace App\Http\Controllers;

use App\Http\Requests\BackupReportRequest;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportBackupController extends Controller
{
    public function index()
    {
        // Default ke bulan ini agar praktis untuk operasional POS.
        $defaultMonth = now()->format('Y-m');

        return view('reports.backup', [
            'defaultMonth' => $defaultMonth,
        ]);
    }

    public function download(BackupReportRequest $request): StreamedResponse
    {
        [$from, $to] = $this->resolvePeriod($request);

        $label = $request->mode === 'month'
            ? $request->month
            : ($from->toDateString() . '_to_' . $to->toDateString());

        $fileName = "backup_laporan_{$label}.sql";

        return response()->streamDownload(function () use ($from, $to, $label) {
            $this->streamSqlHeader($label, $from, $to);

            // 1) categories (hanya yang dipakai transaksi periode)
            $this->streamInsertFromQuery(
                table: 'categories',
                columns: ['id', 'name', 'created_at', 'updated_at'],
                query: DB::table('categories')
                    ->join('products', 'products.category_id', '=', 'categories.id')
                    ->join('transaction_details', 'transaction_details.product_id', '=', 'products.id')
                    ->join('transactions', 'transactions.id', '=', 'transaction_details.transaction_id')
                    ->whereBetween('transactions.transaction_date', [$from, $to])
                    ->select('categories.id', 'categories.name', 'categories.created_at', 'categories.updated_at')
                    ->distinct()
                    ->orderBy('categories.id')
            );

            // 2) products (hanya yang dipakai transaksi periode)
            $this->streamInsertFromQuery(
                table: 'products',
                columns: [
                    // Data pendukung laporan (identitas produk). Tidak mengekspor master data lain yang tidak diperlukan.
                    'id', 'category_id', 'name', 'barcode', 'unit',
                    'created_at', 'updated_at',
                ],
                query: DB::table('products')
                    ->join('transaction_details', 'transaction_details.product_id', '=', 'products.id')
                    ->join('transactions', 'transactions.id', '=', 'transaction_details.transaction_id')
                    ->whereBetween('transactions.transaction_date', [$from, $to])
                    ->select(
                        'products.id',
                        'products.category_id',
                        'products.name',
                        'products.barcode',
                        'products.unit',
                        'products.created_at',
                        'products.updated_at',
                    )
                    ->distinct()
                    ->orderBy('products.id')
            );

            // 3) transactions
            $this->streamInsertFromQuery(
                table: 'transactions',
                columns: [
                    'id', 'user_id', 'transaction_code',
                    'total_price', 'payment_amount', 'change_amount',
                    'transaction_date', 'created_at', 'updated_at',
                ],
                query: DB::table('transactions')
                    ->whereBetween('transaction_date', [$from, $to])
                    ->select(
                        'id',
                        'user_id',
                        'transaction_code',
                        'total_price',
                        'payment_amount',
                        'change_amount',
                        'transaction_date',
                        'created_at',
                        'updated_at',
                    )
                    ->orderBy('id')
            );

            // 4) transaction_details (join ke transactions untuk filter periode)
            $this->streamInsertFromQuery(
                table: 'transaction_details',
                columns: [
                    'id', 'transaction_id', 'product_id',
                    'quantity', 'price', 'subtotal',
                    'created_at', 'updated_at',
                ],
                query: DB::table('transaction_details')
                    ->join('transactions', 'transactions.id', '=', 'transaction_details.transaction_id')
                    ->whereBetween('transactions.transaction_date', [$from, $to])
                    ->select(
                        'transaction_details.id',
                        'transaction_details.transaction_id',
                        'transaction_details.product_id',
                        'transaction_details.quantity',
                        'transaction_details.price',
                        'transaction_details.subtotal',
                        'transaction_details.created_at',
                        'transaction_details.updated_at',
                    )
                    ->orderBy('transaction_details.id')
            );

            $this->streamSqlFooter();
        }, $fileName, [
            'Content-Type' => 'application/sql; charset=UTF-8',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function resolvePeriod(BackupReportRequest $request): array
    {
        if ($request->mode === 'month') {
            $start = Carbon::createFromFormat('Y-m-d', $request->month . '-01')->startOfDay();
            $end = (clone $start)->endOfMonth()->endOfDay();
            return [$start, $end];
        }

        $start = Carbon::parse($request->date_from)->startOfDay();
        $end = Carbon::parse($request->date_to)->endOfDay();

        return [$start, $end];
    }

    private function streamSqlHeader(string $label, Carbon $from, Carbon $to): void
    {
        $driver = DB::getDriverName();

        echo "-- POS Report Backup\n";
        echo "-- Period: {$from->toDateTimeString()} to {$to->toDateTimeString()}\n";
        echo "-- Label: {$label}\n";
        echo "-- Generated at: " . now()->toDateTimeString() . "\n\n";

        // Tujuan: backup transaksi/laporan saja. User/settings tidak disertakan.
        echo "-- NOTE: Restore idealnya dilakukan pada database yang SUDAH memiliki master user.\n";
        echo "--       Untuk mempermudah restore, foreign key checks dimatikan sementara.\n\n";

        if ($driver === 'mysql') {
            echo "SET FOREIGN_KEY_CHECKS=0;\n";
        } elseif ($driver === 'sqlite') {
            echo "PRAGMA foreign_keys=OFF;\n";
        }
        echo "\n";
    }

    private function streamSqlFooter(): void
    {
        $driver = DB::getDriverName();
        echo "\n";
        if ($driver === 'mysql') {
            echo "SET FOREIGN_KEY_CHECKS=1;\n";
        } elseif ($driver === 'sqlite') {
            echo "PRAGMA foreign_keys=ON;\n";
        }
        echo "\n-- End of backup\n";
    }

    private function streamInsertFromQuery(string $table, array $columns, $query): void
    {
        echo "\n-- Table: {$table}\n";

        $query->chunk(500, function ($rows) use ($table, $columns) {
            foreach ($rows as $row) {
                $values = [];
                foreach ($columns as $col) {
                    $values[] = $this->sqlValue($row->{$col} ?? null);
                }

                $colsSql = implode(', ', array_map(fn ($c) => "`{$c}`", $columns));
                $valsSql = implode(', ', $values);
                echo "INSERT INTO `{$table}` ({$colsSql}) VALUES ({$valsSql});\n";
            }
        });
    }

    private function sqlValue($value): string
    {
        if ($value === null) {
            return 'NULL';
        }

        // DB bisa mengembalikan DateTime/Carbon atau string, tergantung driver.
        if ($value instanceof \DateTimeInterface) {
            return "'" . $this->escapeSql($value->format('Y-m-d H:i:s')) . "'";
        }

        if (is_bool($value)) {
            return $value ? '1' : '0';
        }

        if (is_int($value) || is_float($value)) {
            return (string) $value;
        }

        // Decimal di beberapa driver bisa balik sebagai string, jadi treat sebagai string aman.
        return "'" . $this->escapeSql((string) $value) . "'";
    }

    private function escapeSql(string $value): string
    {
        // Escape minimal untuk SQL string literal.
        return str_replace("'", "''", $value);
    }
}

