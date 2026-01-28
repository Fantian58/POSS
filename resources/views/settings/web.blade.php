@extends('layouts.app')

@section('title', 'Web Settings')

@section('content')
<div class="container-fluid">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h2 class="mb-0">Nota Settings</h2>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('settings.web.update') }}" enctype="multipart/form-data">
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Judul / Nama Toko *</label>
                        <input type="text" name="store_name" class="form-control @error('store_name') is-invalid @enderror"
                            value="{{ old('store_name', $setting?->store_name ?? 'TOKO POS') }}" required>
                        @error('store_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Logo Toko</label>
                        <input type="file" name="store_logo" class="form-control @error('store_logo') is-invalid @enderror" accept="image/*">
                        @error('store_logo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        @if(!empty($setting?->store_logo))
                            <div class="mt-2">
                                <div class="small text-muted mb-1">Logo saat ini:</div>
                                <img src="{{ asset('storage/' . $setting->store_logo) }}" alt="Logo" style="max-height: 64px;">
                            </div>
                        @endif
                        <div class="form-text">PNG/JPG maks 2MB.</div>
                    </div>

                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Alamat Toko</label>
                        <input type="text" name="store_address" class="form-control @error('store_address') is-invalid @enderror"
                            value="{{ old('store_address', $setting?->store_address) }}" placeholder="Contoh: Jl. Contoh No. 123">
                        @error('store_address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Telepon</label>
                        <input type="text" name="store_phone" class="form-control @error('store_phone') is-invalid @enderror"
                            value="{{ old('store_phone', $setting?->store_phone) }}" placeholder="Contoh: 081234567890">
                        @error('store_phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Footer Nota</label>
                        <textarea name="receipt_footer" rows="3" class="form-control @error('receipt_footer') is-invalid @enderror"
                            placeholder="Contoh: Terima kasih atas kunjungan Anda">{{ old('receipt_footer', $setting?->receipt_footer) }}</textarea>
                        @error('receipt_footer')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Akan tampil di bagian bawah struk.</div>
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

