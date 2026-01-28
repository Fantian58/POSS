@extends('layouts.app')

@section('title', 'Backup Laporan')

@section('content')
<div class="container-fluid">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h2 class="mb-0">Backup Data Laporan</h2>
    </div>

    <div class="alert alert-info">
        <div class="fw-semibold mb-1">Cakupan backup</div>
        <div class="small">
            Backup ini hanya mencakup data transaksi dan laporan (transaksi, detail transaksi, serta data pendukung produk/kategori yang terkait).
            Data user, setting, dan master data lain tidak disertakan.
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('reports.backup.download') }}">
                @csrf

                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold">Periode Backup</label>
                        <div class="d-flex gap-3 flex-wrap">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="mode" id="mode_month" value="month"
                                    {{ old('mode', 'month') === 'month' ? 'checked' : '' }}>
                                <label class="form-check-label" for="mode_month">Per Bulan</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="mode" id="mode_range" value="range"
                                    {{ old('mode') === 'range' ? 'checked' : '' }}>
                                <label class="form-check-label" for="mode_range">Rentang Tanggal</label>
                            </div>
                        </div>
                        @error('mode')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Bulan (YYYY-MM)</label>
                        <input type="month" class="form-control @error('month') is-invalid @enderror"
                            name="month" value="{{ old('month', $defaultMonth) }}">
                        @error('month')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Contoh: 2026-01</div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Tanggal Awal</label>
                        <input type="date" class="form-control @error('date_from') is-invalid @enderror"
                            name="date_from" value="{{ old('date_from') }}">
                        @error('date_from')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Tanggal Akhir</label>
                        <input type="date" class="form-control @error('date_to') is-invalid @enderror"
                            name="date_to" value="{{ old('date_to') }}">
                        @error('date_to')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-download"></i> Generate & Download SQL
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

