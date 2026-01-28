@extends('layouts.app')

@section('title', 'Laporan Bulanan')

@section('content')
<h2 class="mb-4">Laporan Bulanan</h2>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('reports.monthly') }}" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Bulan</label>
                <input type="month" name="month" class="form-control" value="{{ $month }}">
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary">Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5>Total Transaksi</h5>
                <h3>{{ $totalTransactions }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5>Total Pendapatan</h5>
                <h3>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <h5 class="mb-3">Rincian Harian</h5>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Jumlah Transaksi</th>
                        <th>Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dailyData as $data)
                        <tr>
                            <td>{{ $data['date'] }}</td>
                            <td>{{ $data['count'] }}</td>
                            <td>Rp {{ number_format($data['revenue'], 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center">Tidak ada data</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
