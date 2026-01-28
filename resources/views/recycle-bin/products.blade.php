@extends('layouts.app')

@section('title', 'Recycle Bin - Produk')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Recycle Bin - Produk</h2>
        <div class="btn-group">
            <a href="{{ route('recycle-bin.users') }}" class="btn btn-sm btn-outline-primary">User</a>
            <a href="{{ route('recycle-bin.categories') }}" class="btn btn-sm btn-outline-primary">Kategori</a>
            <a href="{{ route('recycle-bin.products') }}" class="btn btn-sm btn-primary">Produk</a>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('recycle-bin.products') }}" class="row g-3">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Cari nama/barcode..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                    <div class="form-text">Dari tanggal hapus</div>
                </div>
                <div class="col-md-3">
                    <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                    <div class="form-text">Sampai tanggal hapus</div>
                </div>
                <div class="col-md-2 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                    <a href="{{ route('recycle-bin.products') }}" class="btn btn-outline-secondary w-100">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Barcode</th>
                            <th>Kategori</th>
                            <th>Dihapus Pada</th>
                            <th>Dihapus Oleh</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->barcode }}</td>
                                <td>{{ $item->category?->name ?? '-' }}</td>
                                <td>{{ optional($item->deleted_at)->format('d/m/Y H:i') }}</td>
                                <td>{{ $item->deletedBy?->name ?? '-' }}</td>
                                <td class="text-end">
                                    <form method="POST" action="{{ route('recycle-bin.products.restore', $item->id) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Restore produk ini?')">
                                            Restore
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('recycle-bin.products.force-delete', $item->id) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus permanen produk ini?')">
                                            Delete Permanently
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">Tidak ada data produk yang terhapus.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $items->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

