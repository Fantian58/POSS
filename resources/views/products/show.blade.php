@extends('layouts.app')

@section('title', 'Detail Produk')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1">{{ $product->name }}</h2>
        <div class="text-muted small">
            Kategori: <strong>{{ $product->category?->name }}</strong>
        </div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('products.barcode.print', $product) }}" target="_blank" class="btn btn-outline-primary">
            <i class="bi bi-printer"></i> Print Barcode
        </a>
        <a href="{{ route('products.edit', $product) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="mb-3">Barcode</h5>
                <div class="mb-2">
                    <span class="badge bg-light text-dark border">EAN-13</span>
                    <span class="ms-2 text-muted">Kode:</span>
                    <strong>{{ $product->barcode }}</strong>
                </div>
                <div class="p-3 border rounded bg-white">
                    <img
                        src="{{ route('products.barcode-image', ['barcode' => $product->barcode]) }}"
                        alt="Barcode {{ $product->barcode }}"
                        style="max-width: 100%; height: auto;"
                    >
                </div>
                <div class="text-muted small mt-2">
                    Barcode digenerate dinamis dari field <code>products.barcode</code> (tidak disimpan sebagai file).
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="mb-3">Informasi Produk</h5>
                <table class="table table-sm">
                    <tr>
                        <td class="text-muted">Harga Beli</td>
                        <td class="text-end">Rp {{ number_format($product->purchase_price, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Harga Jual</td>
                        <td class="text-end">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Stok</td>
                        <td class="text-end">{{ $product->stock }} {{ $product->unit }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Dibuat</td>
                        <td class="text-end">{{ $product->created_at?->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Diperbarui</td>
                        <td class="text-end">{{ $product->updated_at?->format('d/m/Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

