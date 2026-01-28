@extends('layouts.app')

@section('title', 'Dashboard')

@section('styles')
<style>
    .dashboard-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 2rem 0;
        margin: -1rem -1rem 2rem -1rem;
    }
    
    .stat-card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        overflow: hidden;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }
    
    .stat-card .card-body {
        padding: 1.5rem;
    }
    
    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 1rem;
    }
    
    .stat-icon.primary { background: rgba(13, 110, 253, 0.1); color: #0d6efd; }
    .stat-icon.success { background: rgba(25, 135, 84, 0.1); color: #198754; }
    .stat-icon.warning { background: rgba(255, 193, 7, 0.1); color: #ffc107; }
    .stat-icon.info { background: rgba(13, 202, 240, 0.1); color: #0dcaf0; }
    
    .stat-value {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        color: #2c3e50;
    }
    
    .stat-label {
        color: #6c757d;
        font-size: 0.9rem;
        font-weight: 500;
    }
    
    .low-stock-item {
        border-left: 4px solid #dc3545;
        padding: 0.75rem;
        margin-bottom: 0.5rem;
        background: #fff5f5;
        border-radius: 0 8px 8px 0;
        transition: all 0.2s ease;
    }
    
    .low-stock-item:hover {
        background: #fee;
        transform: translateX(5px);
    }
    
    .stock-badge {
        background: #dc3545;
        color: white;
        padding: 0.25rem 0.5rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
    }
    
    .section-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid #f1f3f4;
    }
    
    .transaction-item {
        padding: 0.75rem;
        border-bottom: 1px solid #f1f3f4;
        transition: background 0.2s ease;
    }
    
    .transaction-item:hover {
        background: #f8f9fa;
    }
    
    .transaction-item:last-child {
        border-bottom: none;
    }
    
    .welcome-text {
        font-size: 1.8rem;
        font-weight: 300;
        margin-bottom: 0.5rem;
    }
    
    .subtitle-text {
        opacity: 0.9;
        font-size: 1rem;
    }
</style>
@endsection

@section('content')
<!-- Dashboard Header -->
<div class="dashboard-header">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="welcome-text">
                    Selamat Datang, {{ auth()->user()->name }}! 👋
                </h1>
                <p class="subtitle-text mb-0">
                    {{ now()->locale('id')->format('l, d F Y') }} | {{ ucfirst(auth()->user()->role) }}
                </p>
            </div>
            <div class="col-md-4 text-md-end">
                <div class="d-flex align-items-center justify-content-md-end">
                    <i class="bi bi-clock me-2"></i>
                    <span>{{ now()->format('H:i') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="stat-icon primary">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <div class="stat-value">{{ number_format($stats['total_products']) }}</div>
                    <div class="stat-label">Total Produk</div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="stat-icon info">
                        <i class="bi bi-archive"></i>
                    </div>
                    <div class="stat-value">{{ number_format($stats['total_stock']) }}</div>
                    <div class="stat-label">Total Stok</div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="stat-icon success">
                        <i class="bi bi-cart-check"></i>
                    </div>
                    <div class="stat-value">{{ number_format($stats['today_transactions']) }}</div>
                    <div class="stat-label">Transaksi Hari Ini</div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="stat-icon warning">
                        <i class="bi bi-currency-dollar"></i>
                    </div>
                    <div class="stat-value">Rp {{ number_format($stats['today_revenue'], 0, ',', '.') }}</div>
                    <div class="stat-label">Pendapatan Hari Ini</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Low Stock Alert (Admin Only) -->
        @if(auth()->user()->isAdmin())
            <div class="col-lg-4 mb-4">
                <div class="card" style="border: none; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.08);">
                    <div class="card-body">
                        <h5 class="section-title">⚠️ Stok Menipis</h5>
                        
                        @if($low_stock_products->count() > 0)
                            @foreach($low_stock_products as $product)
                                <div class="low-stock-item">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong>{{ $product->name }}</strong>
                                            <br>
                                            <small class="text-muted">Kode: {{ $product->barcode }}</small>
                                        </div>
                                        <span class="stock-badge">{{ $product->stock }}</span>
                                    </div>
                                </div>
                            @endforeach
                            
                            <div class="text-center mt-3">
                                <a href="{{ route('products.index') }}" class="btn btn-sm btn-danger">
                                    <i class="bi bi-arrow-up-circle"></i> Restock Sekarang
                                </a>
                            </div>
                        @else
                            <div class="text-center text-muted py-3">
                                <i class="bi bi-check-circle fs-1 text-success"></i>
                                <p class="mb-0 mt-2">Semua stok aman ✅</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        <!-- Recent Transactions (Admin Only) -->
        @if(auth()->user()->isAdmin() && $recent_transactions)
            <div class="col-lg-8 mb-4">
                <div class="card" style="border: none; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.08);">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="section-title mb-0">📋 Transaksi Terbaru</h5>
                            <a href="{{ route('reports.transaction-history') }}" class="btn btn-sm btn-outline-primary">
                                Lihat Semua
                            </a>
                        </div>
                        
                        @if($recent_transactions->count() > 0)
                            @foreach($recent_transactions as $transaction)
                                <div class="transaction-item">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong>{{ $transaction->transaction_code }}</strong>
                                            <br>
                                            <small class="text-muted">
                                                <i class="bi bi-person"></i> {{ $transaction->user->name }} • 
                                                <i class="bi bi-clock"></i> {{ $transaction->transaction_date->format('H:i') }}
                                            </small>
                                        </div>
                                        <div class="text-end">
                                            <strong class="text-success">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</strong>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-1"></i>
                                <p class="mb-0 mt-2">Belum ada transaksi hari ini</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        <!-- Cashier View - Simple Summary -->
        @if(!auth()->user()->isAdmin())
            <div class="col-lg-8 mb-4">
                <div class="card" style="border: none; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.08);">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-shop fs-1 text-primary mb-3"></i>
                        <h4>Selamat Bekerja! 🎯</h4>
                        <p class="text-muted">
                            Dashboard siap digunakan. Klik "Transaksi Baru" untuk memulai penjualan.
                        </p>
                        <a href="{{ route('transactions.index') }}" class="btn btn-primary btn-lg mt-3">
                            <i class="bi bi-plus-circle"></i> Mulai Transaksi
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
