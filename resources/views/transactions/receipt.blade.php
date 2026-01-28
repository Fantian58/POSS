@extends('layouts.app')

@section('title', 'Struk Transaksi')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5>Struk Transaksi</h5>
                <div>
                    <a href="{{ route('transactions.print', $transaction) }}" target="_blank" class="btn btn-sm btn-primary me-2">
                        <i class="bi bi-printer"></i> Cetak 58mm
                    </a>
                    <a href="{{ route('transactions.print80mm', $transaction) }}" target="_blank" class="btn btn-sm btn-secondary">
                        <i class="bi bi-printer"></i> Cetak 80mm
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    @if(!empty($webSettings['store_logo']))
                        <img src="{{ asset('storage/' . $webSettings['store_logo']) }}" alt="Logo" style="max-height: 64px;" class="mb-2">
                    @endif
                    <h4>{{ $webSettings['store_name'] }}</h4>
                    <p class="text-muted small">
                        @if(!empty($webSettings['store_address']))
                            {{ $webSettings['store_address'] }}<br>
                        @endif
                        @if(!empty($webSettings['store_phone']))
                            Telp: {{ $webSettings['store_phone'] }}
                        @endif
                    </p>
                </div>
                <hr>
                <div class="mb-3">
                    <strong>Kode Transaksi:</strong> {{ $transaction->transaction_code }}<br>
                    <strong>Tanggal:</strong> {{ $transaction->transaction_date->format('d/m/Y H:i:s') }}<br>
                    <strong>Kasir:</strong> {{ $transaction->user->name }}
                </div>
                <hr>
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th class="text-end">Qty</th>
                            <th class="text-end">Harga</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transaction->transactionDetails as $detail)
                            <tr>
                                <td>{{ $detail->product->name }}</td>
                                <td class="text-end">{{ $detail->quantity }}</td>
                                <td class="text-end">Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                                <td class="text-end">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3">Total</th>
                            <th class="text-end">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</th>
                        </tr>
                        <tr>
                            <th colspan="3">Bayar</th>
                            <th class="text-end">Rp {{ number_format($transaction->payment_amount, 0, ',', '.') }}</th>
                        </tr>
                        <tr>
                            <th colspan="3">Kembalian</th>
                            <th class="text-end">Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</th>
                        </tr>
                    </tfoot>
                </table>
                <hr>
                <div class="text-center">
                    <p class="text-muted small">{{ $webSettings['receipt_footer'] }}</p>
                </div>
                <div class="mt-3">
                    <a href="{{ route('transactions.index') }}" class="btn btn-primary">Transaksi Baru</a>
                    <a href="{{ route('transactions.history') }}" class="btn btn-outline-secondary">Riwayat</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
