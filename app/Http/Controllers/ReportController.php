<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Display dashboard with summary and charts.
     */
    public function dashboard(Request $request)
    {
        $dateFrom = $request->date_from ?? now()->subDays(30)->toDateString();
        $dateTo = $request->date_to ?? now()->toDateString();
        $userId = $request->user_id ?? null;

        // Summary Statistics
        $query = Transaction::whereBetween('transaction_date', [$dateFrom, $dateTo]);
        
        if ($userId) {
            $query->where('user_id', $userId);
        }

        $totalTransactions = $query->count();
        $totalRevenue = $query->sum('total_price');
        $totalProductsSold = TransactionDetail::whereHas('transaction', function($q) use ($dateFrom, $dateTo, $userId) {
            $q->whereBetween('transaction_date', [$dateFrom, $dateTo]);
            if ($userId) {
                $q->where('user_id', $userId);
            }
        })->sum('quantity');
        
        $avgTransactionValue = $totalTransactions > 0 ? $totalRevenue / $totalTransactions : 0;

        // Daily Sales Chart Data (Last 7 Days)
        $dailySales = Transaction::whereDate('transaction_date', '>=', now()->subDays(6))
            ->when($userId, function($q) use ($userId) {
                return $q->where('user_id', $userId);
            })
            ->selectRaw('DATE(transaction_date) as date, COUNT(*) as transactions, SUM(total_price) as revenue')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Last 1 Month Sales Chart Data (grouped daily for last 30 days)
        $monthlySales = Transaction::whereDate('transaction_date', '>=', now()->subDays(29))
            ->when($userId, function($q) use ($userId) {
                return $q->where('user_id', $userId);
            })
            ->selectRaw('DATE(transaction_date) as date, COUNT(*) as transactions, SUM(total_price) as revenue')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Best Selling Products (for table only)
        $bestSelling = DB::table('transaction_details')
            ->join('products', 'transaction_details.product_id', '=', 'products.id')
            ->join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
            ->whereBetween('transactions.transaction_date', [$dateFrom, $dateTo])
            ->when($userId, function($q) use ($userId) {
                return $q->where('transactions.user_id', $userId);
            })
            ->select(
                'products.name',
                DB::raw('SUM(transaction_details.quantity) as total_sold'),
                DB::raw('SUM(transaction_details.subtotal) as total_revenue')
            )
            ->groupBy('products.id', 'products.name')
            ->orderBy('total_sold', 'desc')
            ->limit(10)
            ->get();

        $users = \App\Models\User::orderBy('name')->get();

        return view('reports.dashboard', compact(
            'totalTransactions',
            'totalRevenue', 
            'totalProductsSold',
            'avgTransactionValue',
            'dailySales',
            'monthlySales',
            'bestSelling',
            'dateFrom',
            'dateTo',
            'userId',
            'users'
        ));
    }

    /**
     * Display daily report.
     */
    public function daily(Request $request)
    {
        $date = $request->date ?? today()->toDateString();
        
        $transactions = Transaction::whereDate('transaction_date', $date)
            ->with('user')
            ->orderBy('transaction_date')
            ->get();

        $totalRevenue = $transactions->sum('total_price');
        $totalTransactions = $transactions->count();

        return view('reports.daily', compact('transactions', 'totalRevenue', 'totalTransactions', 'date'));
    }

    /**
     * Display weekly report.
     */
    public function weekly(Request $request)
    {
        $weekStart = $request->week_start ?? now()->startOfWeek()->toDateString();
        $weekEnd = $request->week_end ?? now()->endOfWeek()->toDateString();

        $transactions = Transaction::whereBetween('transaction_date', [$weekStart, $weekEnd])
            ->with('user')
            ->orderBy('transaction_date')
            ->get();

        $totalRevenue = $transactions->sum('total_price');
        $totalTransactions = $transactions->count();

        // Group by day
        $dailyData = $transactions->groupBy(function($item) {
            return $item->transaction_date->format('Y-m-d');
        })->map(function($dayTransactions) {
            return [
                'date' => $dayTransactions->first()->transaction_date->format('d/m/Y'),
                'count' => $dayTransactions->count(),
                'revenue' => $dayTransactions->sum('total_price'),
            ];
        });

        return view('reports.weekly', compact('transactions', 'totalRevenue', 'totalTransactions', 'dailyData', 'weekStart', 'weekEnd'));
    }

    /**
     * Display monthly report.
     */
    public function monthly(Request $request)
    {
        $month = $request->month ?? now()->format('Y-m');
        $monthStart = $month . '-01';
        $monthEnd = now()->parse($monthStart)->endOfMonth()->toDateString();

        $transactions = Transaction::whereBetween('transaction_date', [$monthStart, $monthEnd])
            ->with('user')
            ->orderBy('transaction_date')
            ->get();

        $totalRevenue = $transactions->sum('total_price');
        $totalTransactions = $transactions->count();

        // Group by day
        $dailyData = $transactions->groupBy(function($item) {
            return $item->transaction_date->format('Y-m-d');
        })->map(function($dayTransactions) {
            return [
                'date' => $dayTransactions->first()->transaction_date->format('d/m/Y'),
                'count' => $dayTransactions->count(),
                'revenue' => $dayTransactions->sum('total_price'),
            ];
        });

        return view('reports.monthly', compact('transactions', 'totalRevenue', 'totalTransactions', 'dailyData', 'month'));
    }

    /**
     * Display best selling products report.
     */
    public function bestSelling(Request $request)
    {
        $dateFrom = $request->date_from ?? now()->subDays(30)->toDateString();
        $dateTo = $request->date_to ?? now()->toDateString();

        $bestSelling = DB::table('transaction_details')
            ->join('products', 'transaction_details.product_id', '=', 'products.id')
            ->join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
            ->whereBetween('transactions.transaction_date', [$dateFrom, $dateTo])
            ->select(
                'products.id',
                'products.name',
                'products.barcode',
                DB::raw('SUM(transaction_details.quantity) as total_sold'),
                DB::raw('SUM(transaction_details.subtotal) as total_revenue')
            )
            ->groupBy('products.id', 'products.name', 'products.barcode')
            ->orderBy('total_sold', 'desc')
            ->paginate(20);

        return view('reports.best-selling', compact('bestSelling', 'dateFrom', 'dateTo'));
    }

    /**
     * Display transaction history report.
     */
    public function transactionHistory(Request $request)
    {
        $query = Transaction::with('user', 'transactionDetails.product');

        if ($request->has('date_from')) {
            $query->whereDate('transaction_date', '>=', $request->date_from);
        }

        if ($request->has('date_to')) {
            $query->whereDate('transaction_date', '<=', $request->date_to);
        }

        if ($request->has('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $transactions = $query->orderBy('transaction_date', 'desc')->paginate(20);
        $users = \App\Models\User::orderBy('name')->get();

        return view('reports.transaction-history', compact('transactions', 'users'));
    }
}
