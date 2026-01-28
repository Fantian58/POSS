@extends('layouts.app')

@section('title', 'Produk')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Manajemen Produk</h2>
    <a href="{{ route('products.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Tambah Produk
    </a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('products.index') }}" class="row g-3">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Cari produk atau barcode..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="category_id" class="form-select">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary">Cari</button>
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Barcode</th>
                        <th>Gambar Barcode</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Harga Beli</th>
                        <th>Harga Jual</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>
                                <small class="text-muted d-block">{{ $product->barcode }}</small>
                            </td>
                            <td>
                                <div class="barcode-container" style="position: relative;">
                                    @php
                                        $barcodeUrl = route('products.barcode-image', ['barcode' => $product->barcode]);
                                        $barcodeUrlWithVersion = $barcodeUrl . '?v=' . ($product->updated_at?->timestamp ?? time());
                                    @endphp
                                    <img src="{{ $barcodeUrlWithVersion }}" 
                                         alt="Barcode {{ $product->barcode }}" 
                                         class="barcode-image" 
                                         data-barcode="{{ $product->barcode }}"
                                         style="max-height: 60px; max-width: 250px; cursor: pointer; border: 1px solid #ddd; padding: 5px; background: white; display: block;"
                                         onclick="window.open('{{ $barcodeUrl }}', '_blank')"
                                         title="Klik untuk melihat ukuran penuh - Barcode: {{ $product->barcode }}"
                                         loading="lazy">
                                </div>
                            </td>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->category->name }}</td>
                            <td>Rp {{ number_format($product->purchase_price, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($product->selling_price, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge {{ $product->stock < 10 ? 'bg-warning' : 'bg-success' }}">
                                    {{ $product->stock }}
                                </span>
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#restockModal{{ $product->id }}">
                                    <i class="bi bi-box-arrow-in-down"></i> Restock
                                </button>
                                <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-secondary">
                                    <i class="bi bi-eye"></i> Detail
                                </button>
                                <button type="button"
                                        class="btn btn-sm btn-outline-primary js-print-barcode"
                                        data-print-url="{{ route('products.barcode.print', $product) }}"
                                        data-product-name="{{ $product->name }}">
                                    <i class="bi bi-printer"></i> Print
                                </button>
                                <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                @if(auth()->user()->isSuperadmin())
                                    <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus produk ini? (soft delete)')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                        <!-- Restock Modal -->
                        <div class="modal fade" id="restockModal{{ $product->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="{{ route('products.restock', $product) }}" method="POST">
                                        @csrf
                                        <div class="modal-header">
                                            <h5 class="modal-title">Restock {{ $product->name }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Stok saat ini: <strong>{{ $product->stock }} {{ $product->unit }}</strong></p>
                                            <div class="mb-3">
                                                <label class="form-label">Jumlah Tambahan</label>
                                                <input type="number" name="stock" class="form-control" min="1" required>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary">Tambah Stok</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center">Tidak ada produk</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            {{ $products->links() }}
        </div>
    </div>
</div>

<style>
.barcode-image {
    transition: transform 0.2s, box-shadow 0.2s;
    display: block;
    margin: 0 auto;
}
.barcode-image:hover {
    transform: scale(1.15);
    box-shadow: 0 2px 8px rgba(0,0,0,0.2);
}
.barcode-container {
    min-height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Barcode image hover effects
    const barcodeImages = document.querySelectorAll('.barcode-image');
    
    barcodeImages.forEach(function(img) {
        img.addEventListener('mouseenter', function() {
            this.style.opacity = '1';
        });
        
        img.addEventListener('mouseleave', function() {
            this.style.opacity = '0.8';
        });
        
        img.addEventListener('error', function() {
            this.src = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTIwIGhlaWdodD0iNDUiIHZpZXdCb3BnPSJkZWN0IiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPjxyZWN0Ij48cmVjdCB3aWR0aD0iMTIwIiBoZWlnaHQ9IjQ1IiB2aWV3Qm94PSIwIDAgMTIwIiBmaWxsPSIjZjhmZmEiLz48dGV4dCB4PSI2MCI+PHJlY3Q+eD0iNjAiIHl4PSI2MCI+PHJlY3Q+PHJlY3Q+PC9zdmciPjwvc3ZnPg==';
        });
    });
});
</script>

<!-- Print Barcode Modal -->
<div class="modal fade" id="printBarcodeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="printBarcodeForm" method="GET" target="_blank">
                <div class="modal-header">
                    <h5 class="modal-title">Cetak Barcode</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2 text-muted small">Produk: <span id="printBarcodeProductName" class="fw-semibold"></span></div>

                    <label class="form-label fw-semibold">Jumlah Barcode</label>
                    <div class="input-group">
                        <button class="btn btn-outline-secondary" type="button" id="qtyMinus">−</button>
                        <input type="number" class="form-control text-center" name="qty" id="printQty" value="1" min="1" max="200" required>
                        <button class="btn btn-outline-secondary" type="button" id="qtyPlus">+</button>
                    </div>
                    <div class="form-text">Minimal 1, maksimal 200.</div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-printer"></i> Cetak
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalEl = document.getElementById('printBarcodeModal');
    const modal = new bootstrap.Modal(modalEl);
    const form = document.getElementById('printBarcodeForm');
    const qtyInput = document.getElementById('printQty');
    const nameEl = document.getElementById('printBarcodeProductName');

    function clampQty(val) {
        const n = parseInt(val, 10);
        if (isNaN(n)) return 1;
        return Math.min(200, Math.max(1, n));
    }

    document.querySelectorAll('.js-print-barcode').forEach(btn => {
        btn.addEventListener('click', () => {
            form.action = btn.getAttribute('data-print-url');
            nameEl.textContent = btn.getAttribute('data-product-name') || '-';
            qtyInput.value = 1;
            modal.show();
        });
    });

    document.getElementById('qtyMinus').addEventListener('click', () => {
        qtyInput.value = clampQty((parseInt(qtyInput.value || '1', 10) - 1));
    });
    document.getElementById('qtyPlus').addEventListener('click', () => {
        qtyInput.value = clampQty((parseInt(qtyInput.value || '1', 10) + 1));
    });
    qtyInput.addEventListener('input', () => {
        qtyInput.value = clampQty(qtyInput.value);
    });
});
</script>
@endpush
@endsection
