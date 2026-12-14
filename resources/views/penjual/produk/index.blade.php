@extends('layouts.pembeli')

@section('title', 'Produk Saya')

@push('styles')
<style>
    .thumb { width: 46px; height: 46px; border-radius: 10px; object-fit: cover; background: var(--brand-soft); }
    .page-link { color: var(--brand); } .active > .page-link { background: var(--brand); border-color: var(--brand); color: #fff; }
</style>
@endpush

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
    <div>
        <h4 class="fw-bold mb-0">Produk Saya</h4>
        <div class="small text-muted">Kelola produk dari {{ auth()->user()->umkmProfile->nama_umkm }}</div>
    </div>
    <a href="{{ route('penjual.produk.create') }}" class="btn btn-brand btn-sm px-3 py-2"><i class="fas fa-plus me-1"></i>Tambah Produk</a>
</div>

<div class="row g-3 mb-3">
    <div class="col-4"><div class="stat" style="border-left-color:#7C22D6;"><div class="lb">Total Produk</div><div class="vl">{{ $stats['total'] }}</div></div></div>
    <div class="col-4"><div class="stat" style="border-left-color:#16A34A;"><div class="lb">Aktif</div><div class="vl">{{ $stats['aktif'] }}</div></div></div>
    <div class="col-4"><div class="stat" style="border-left-color:#DC3545;"><div class="lb">Stok Habis</div><div class="vl">{{ $stats['habis'] }}</div></div></div>
</div>

<div class="box mb-3">
    <form method="GET" action="{{ route('penjual.produk.index') }}" class="row g-2 align-items-end">
        <div class="col-12 col-md-6">
            <label class="form-label small fw-semibold mb-1">Cari produk</label>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nama produk...">
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label small fw-semibold mb-1">Status</label>
            <select name="status" class="form-select">
                <option value="">Semua</option>
                <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="nonaktif" {{ request('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
            </select>
        </div>
        <div class="col-6 col-md-3 d-flex gap-2">
            <button class="btn btn-brand flex-grow-1" type="submit"><i class="fas fa-magnifying-glass"></i></button>
            <a href="{{ route('penjual.produk.index') }}" class="btn btn-outline-secondary" title="Reset"><i class="fas fa-rotate-left"></i></a>
        </div>
    </form>
</div>

<div class="box">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr><th>Foto</th><th>Produk</th><th>Harga</th><th>Stok</th><th>Status</th><th class="text-end">Aksi</th></tr>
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
                        <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td>
                            @if($item->stock < 1)
                                <span class="badge bg-danger">Habis</span>
                            @else
                                {{ $item->stock }}
                            @endif
                        </td>
                        <td>
                            <form action="{{ route('penjual.produk.toggle', $item) }}" method="POST">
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
                                <a href="{{ route('penjual.produk.edit', $item) }}" class="btn btn-sm btn-warning" title="Edit"><i class="fas fa-pen"></i></a>
                                <form action="{{ route('penjual.produk.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada produk. Klik <strong>Tambah Produk</strong> untuk mulai berjualan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pt-3">{{ $products->links() }}</div>
</div>
@endsection
