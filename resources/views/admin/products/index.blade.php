@extends('layouts.admin')

@section('title', 'Produk')
@section('heading', 'Kelola Produk')

@section('content')
<div class="panel mb-3 p-3">
    <form method="GET" action="{{ route('admin.products.index') }}" class="row g-2 align-items-end">
        <div class="col-12 col-md-4">
            <label class="form-label small fw-semibold mb-1">Cari produk</label>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nama produk...">
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label small fw-semibold mb-1">Kategori</label>
            <select name="category" class="form-select">
                <option value="">Semua</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ (string) request('category') === (string) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label small fw-semibold mb-1">Status</label>
            <select name="status" class="form-select">
                <option value="">Semua</option>
                <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="nonaktif" {{ request('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
            </select>
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label small fw-semibold mb-1">Pemilik</label>
            <select name="owner" class="form-select">
                <option value="">Semua</option>
                <option value="admin" {{ request('owner') === 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="user" {{ request('owner') === 'user' ? 'selected' : '' }}>Pengguna</option>
            </select>
        </div>
        <div class="col-6 col-md-2 d-flex gap-2">
            <button class="btn btn-primary flex-grow-1" type="submit"><i class="fas fa-magnifying-glass"></i></button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary" title="Reset"><i class="fas fa-rotate-left"></i></a>
        </div>
    </form>
</div>

<div class="panel">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 p-3 p-lg-4 pb-2">
        <h2 class="panel-title h6">Semua Produk <span class="text-muted fw-normal">({{ $products->total() }})</span></h2>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm fw-semibold"><i class="fas fa-plus me-1"></i>Tambah Produk</a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr><th>Foto</th><th>Produk</th><th>Pemilik</th><th>Harga</th><th>Stok</th><th>Status</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($products as $item)
                    @php $imgUrl = optional($item->images->first())->image_url; @endphp
                    <tr>
                        <td>
                            @if($imgUrl)
                                <img src="{{ $imgUrl }}" alt="{{ $item->name }}" class="thumb">
                            @else
                                <div class="thumb d-flex align-items-center justify-content-center text-muted"><i class="fas fa-image"></i></div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $item->name }}</div>
                            <div class="small text-muted">{{ $item->category->name ?? '-' }}{{ $item->city ? ' · ' . $item->city : '' }}</div>
                        </td>
                        <td class="small">
                            {{ $item->user->name ?? '-' }}
                            @if($item->user && $item->user->isAdmin())
                                <span class="badge" style="background: var(--brand-soft); color: var(--brand);">Admin</span>
                            @endif
                        </td>
                        <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td>
                            @if($item->stock < 1)
                                <span class="badge bg-danger">Habis</span>
                            @else
                                {{ $item->stock }}
                            @endif
                        </td>
                        <td>
                            <form action="{{ route('admin.products.toggle', $item) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="badge border-0 {{ $item->is_active ? 'bg-success' : 'bg-secondary' }}" title="Klik untuk {{ $item->is_active ? 'menonaktifkan' : 'mengaktifkan' }}">
                                    {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                </button>
                            </form>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('products.show', $item->id) }}" class="btn btn-sm btn-outline-secondary" title="Lihat"><i class="fas fa-eye"></i></a>
                                <a href="{{ route('admin.products.edit', $item) }}" class="btn btn-sm btn-warning" title="Edit"><i class="fas fa-pen"></i></a>
                                <form action="{{ route('admin.products.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada produk yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-3">{{ $products->links() }}</div>
</div>
@endsection
