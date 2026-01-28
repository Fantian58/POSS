@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
<h2 class="mb-4">Edit Produk</h2>

<div class="card">
    <div class="card-body">
        <form action="{{ route('products.update', $product) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Kategori *</label>
                <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                    <option value="">Pilih Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Produk *</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $product->name) }}" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Barcode * <small class="text-muted">(12/13 digit EAN)</small></label>
                <div class="input-group">
                    <input type="text" name="barcode" id="barcode-input" class="form-control @error('barcode') is-invalid @enderror" value="{{ old('barcode', $product->barcode) }}" required>
                </div>
                @error('barcode')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
                <div id="barcode-preview" class="mt-2">
                    <small class="text-muted d-block mb-1">Preview Barcode:</small>
                    <img id="barcode-image" src="{{ route('products.barcode-image', $product->barcode) }}" alt="Barcode Preview" class="border p-2 bg-white" style="max-height: 80px;">
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Harga Beli *</label>
                    <input type="number" name="purchase_price" class="form-control @error('purchase_price') is-invalid @enderror" value="{{ old('purchase_price', $product->purchase_price) }}" min="0" step="0.01" required>
                    @error('purchase_price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Harga Jual *</label>
                    <input type="number" name="selling_price" class="form-control @error('selling_price') is-invalid @enderror" value="{{ old('selling_price', $product->selling_price) }}" min="0" step="0.01" required>
                    @error('selling_price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Stok *</label>
                    <input type="number" name="stock" class="form-control @error('stock') is-invalid @enderror" value="{{ old('stock', $product->stock) }}" min="0" required>
                    @error('stock')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Satuan *</label>
                    <input type="text" name="unit" class="form-control @error('unit') is-invalid @enderror" value="{{ old('unit', $product->unit) }}" required>
                    @error('unit')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const barcodeInput = document.getElementById('barcode-input');
    const barcodePreview = document.getElementById('barcode-preview');
    const barcodeImage = document.getElementById('barcode-image');
    
    // Update preview saat barcode diubah
    barcodeInput.addEventListener('input', function() {
        const barcode = this.value.trim();
        if (barcode) {
            barcodeImage.src = '{{ route("products.barcode-image", ":barcode") }}'.replace(':barcode', encodeURIComponent(barcode));
            barcodePreview.style.display = 'block';
        } else {
            barcodePreview.style.display = 'none';
        }
    });
});
</script>
@endsection
