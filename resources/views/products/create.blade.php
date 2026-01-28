@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')
<h2 class="mb-4">Tambah Produk</h2>

<div class="card">
    <div class="card-body">
        <form action="{{ route('products.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Kategori *</label>
                <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                    <option value="">Pilih Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Produk *</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Barcode <small class="text-muted">(kosongkan untuk generate EAN-13 otomatis)</small></label>
                <div class="input-group">
                    <input type="text" name="barcode" id="barcode-input" class="form-control @error('barcode') is-invalid @enderror" value="{{ old('barcode') }}" placeholder="Isi 12/13 digit atau kosongkan untuk auto">
                    <button type="button" class="btn btn-outline-secondary" id="generate-barcode-btn" title="Generate Barcode Otomatis">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-upc-scan" viewBox="0 0 16 16">
                            <path d="M1.5 1a.5.5 0 0 0-.5.5v3a.5.5 0 0 1-1 0v-3A1.5 1.5 0 0 1 1.5 0h3a.5.5 0 0 1 0 1zM11 1.5a.5.5 0 0 1 .5-.5h3A1.5 1.5 0 0 1 16 2.5v3a.5.5 0 0 1-1 0v-3a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 1-.5-.5M1.5 11a.5.5 0 0 1 .5.5v3a.5.5 0 0 0 .5.5h3a.5.5 0 0 1 0 1h-3A1.5 1.5 0 0 1 0 14.5v-3a.5.5 0 0 1 .5-.5zm14 0a.5.5 0 0 1 .5.5v3a1.5 1.5 0 0 1-1.5 1.5h-3a.5.5 0 0 1 0-1h3a.5.5 0 0 0 .5-.5v-3a.5.5 0 0 1 .5-.5M3 4.5a.5.5 0 0 1 1 0v7a.5.5 0 0 1-1 0zm2 0a.5.5 0 0 1 1 0v7a.5.5 0 0 1-1 0zm2 0a.5.5 0 0 1 1 0v7a.5.5 0 0 1-1 0zm2 0a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zm3 0a.5.5 0 0 1 1 0v7a.5.5 0 0 1-1 0z"/>
                        </svg> Generate
                    </button>
                </div>
                @error('barcode')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
                <div id="barcode-preview" class="mt-2" style="display: none;">
                    <small class="text-muted d-block mb-1">Preview Barcode:</small>
                    <img id="barcode-image" src="" alt="Barcode Preview" class="border p-2 bg-white" style="max-height: 80px;">
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Harga Beli *</label>
                    <input type="number" name="purchase_price" class="form-control @error('purchase_price') is-invalid @enderror" value="{{ old('purchase_price') }}" min="0" step="0.01" required>
                    @error('purchase_price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Harga Jual *</label>
                    <input type="number" name="selling_price" class="form-control @error('selling_price') is-invalid @enderror" value="{{ old('selling_price') }}" min="0" step="0.01" required>
                    @error('selling_price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Stok *</label>
                    <input type="number" name="stock" class="form-control @error('stock') is-invalid @enderror" value="{{ old('stock', 0) }}" min="0" required>
                    @error('stock')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Satuan *</label>
                    <input type="text" name="unit" class="form-control @error('unit') is-invalid @enderror" value="{{ old('unit') }}" placeholder="contoh: pcs, bungkus, box" required>
                    @error('unit')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const barcodeInput = document.getElementById('barcode-input');
    const generateBtn = document.getElementById('generate-barcode-btn');
    const barcodePreview = document.getElementById('barcode-preview');
    const barcodeImage = document.getElementById('barcode-image');
    
    // Generate barcode otomatis
    generateBtn.addEventListener('click', function() {
        fetch('{{ route("products.generate-barcode") }}')
            .then(response => response.json())
            .then(data => {
                barcodeInput.value = data.barcode;
                updateBarcodePreview(data.barcode);
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Gagal generate barcode. Silakan coba lagi.');
            });
    });
    
    // Update preview saat barcode diubah
    barcodeInput.addEventListener('input', function() {
        const barcode = this.value.trim();
        if (barcode) {
            updateBarcodePreview(barcode);
        } else {
            barcodePreview.style.display = 'none';
        }
    });
    
    // Update barcode preview
    function updateBarcodePreview(barcode) {
        if (barcode) {
            barcodeImage.src = '{{ route("products.barcode-image", ":barcode") }}'.replace(':barcode', encodeURIComponent(barcode));
            barcodePreview.style.display = 'block';
        }
    }
    
    // Generate otomatis saat form di-submit jika barcode kosong
    document.querySelector('form').addEventListener('submit', function(e) {
        if (!barcodeInput.value.trim()) {
            e.preventDefault();
            // Generate barcode terlebih dahulu
            fetch('{{ route("products.generate-barcode") }}')
                .then(response => response.json())
                .then(data => {
                    barcodeInput.value = data.barcode;
                    updateBarcodePreview(data.barcode);
                    // Submit form setelah barcode di-generate
                    setTimeout(() => {
                        document.querySelector('form').submit();
                    }, 300);
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Gagal generate barcode. Silakan klik tombol Generate atau isi barcode manual.');
                });
        }
    });
});
</script>
@endsection
