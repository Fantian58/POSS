@extends('layouts.print')

@section('title', 'Cetak Barcode - Multiple Produk')

@push('styles')
<style>
    .page {
        padding: 5mm;
        width: 210mm; /* A4 width */
        height: 297mm; /* A4 height */
        box-sizing: border-box;
        margin: 0;
    }
    
    /* Grid 3 kolom x 8 baris = 24 barcode per halaman */
    .grid {
        display: grid;
        grid-template-columns: repeat(3, 65mm); /* Fixed width 65mm per kolom */
        grid-template-rows: repeat(8, 33mm); /* Fixed height 33mm per baris */
        gap: 1mm;
        width: 100%;
        height: calc(100% - 10mm);
        justify-content: center;
    }
    
    /* Label size fixed */
    .label {
        width: 65mm;
        height: 33mm;
        border: 1px solid #e5e7eb;
        padding: 2mm;
        box-sizing: border-box;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        background: #fff;
        page-break-inside: avoid;
    }
    
    .label .name {
        font-size: 8pt;
        font-weight: 600;
        line-height: 1.1;
        height: 8mm;
        overflow: hidden;
        text-overflow: ellipsis;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }
    
    .label .barcode {
        text-align: center;
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        padding: 2mm 0;
    }
    
    .label .barcode img {
        max-width: 100%;
        max-height: 22mm;
        height: auto;
        object-fit: contain;
    }
    
    .label .code {
        font-size: 7pt;
        margin-top: 1mm;
        color: #111827;
        letter-spacing: 0.2px;
        font-family: 'Courier New', monospace;
        height: 6mm;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    
    /* Page break untuk setiap 24 barcode */
    .page-break {
        page-break-after: always;
    }
    
    @media print {
        .page { 
            padding: 3mm;
            margin: 0;
        }
        .label { 
            border: 1px solid #e5e7eb;
        }
        .grid { 
            gap: 0.5mm;
        }
        @page {
            size: A4;
            margin: 0;
        }
    }
</style>
@endpush

@section('content')
@php
    // Hitung total barcode yang akan dicetak
    $totalBarcodes = 0;
    foreach($products as $product) {
        $totalBarcodes += $copies;
    }
    
    $barcodesPerPage = 24; // 8 kolom x 3 baris
    $totalPages = ceil($totalBarcodes / $barcodesPerPage);
    
    // Buat array semua barcode yang akan dicetak
    $allBarcodes = [];
    foreach($products as $product) {
        for($i = 1; $i <= $copies; $i++) {
            $allBarcodes[] = $product;
        }
    }
@endphp

@for($page = 1; $page <= $totalPages; $page++)
    <div class="page {{ $page < $totalPages ? 'page-break' : '' }}">
        <div class="grid">
            @for($i = 1; $i <= $barcodesPerPage; $i++)
                @php
                    $currentIndex = ($page - 1) * $barcodesPerPage + $i - 1;
                    if ($currentIndex >= count($allBarcodes)) break;
                    $product = $allBarcodes[$currentIndex];
                @endphp
                <div class="label">
                    <div class="name">{{ $product->name }}</div>
                    <div class="barcode">
                        <img src="{{ route('products.barcode-image', ['barcode' => $product->barcode]) }}" alt="Barcode {{ $product->barcode }}">
                        <div class="code">{{ $product->barcode }}</div>
                    </div>
                </div>
            @endfor
        </div>
    </div>
@endfor
@endsection

