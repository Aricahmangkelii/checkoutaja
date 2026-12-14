@extends('layouts.admin')

@section('title', 'Pengguna')
@section('heading', 'Kelola Pengguna')

@section('content')
<div class="panel mb-3 p-3">
    <form method="GET" action="{{ route('admin.users.index') }}" class="row g-2 align-items-end">
        <div class="col-12 col-md-6">
            <label class="form-label small fw-semibold mb-1">Cari pengguna</label>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nama atau email...">
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label small fw-semibold mb-1">Role</label>
            <select name="role" class="form-select">
                <option value="">Semua</option>
                <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="user" {{ request('role') === 'user' ? 'selected' : '' }}>Pengguna</option>
            </select>
        </div>
        <div class="col-6 col-md-3 d-flex gap-2">
            <button class="btn btn-primary flex-grow-1" type="submit"><i class="fas fa-magnifying-glass"></i></button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary" title="Reset"><i class="fas fa-rotate-left"></i></a>
        </div>
    </form>
</div>

<div class="panel">
    <div class="p-3 p-lg-4 pb-2">
        <h2 class="panel-title h6">Daftar Pengguna <span class="text-muted fw-normal">({{ $users->total() }})</span></h2>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Nama</th><th>Email</th><th>Produk</th><th>Pesanan</th><th>Role</th><th>Bergabung</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
                @forelse($users as $u)
                    @php $isSelf = $u->id === auth()->id(); @endphp
                    <tr>
                        <td class="fw-semibold">{{ $u->name }} @if($isSelf)<span class="badge bg-light text-dark border">Anda</span>@endif</td>
                        <td class="small">{{ $u->email }}</td>
                        <td>{{ $u->products_count }}</td>
                        <td>{{ $u->orders_count }}</td>
                        <td>
                            @if($isSelf)
                                <span class="badge" style="background: var(--brand-soft); color: var(--brand);">Admin</span>
                            @else
                                <form action="{{ route('admin.users.role', $u) }}" method="POST" class="d-flex gap-1">
                                    @csrf
                                    @method('PATCH')
                                    <select name="role" class="form-select form-select-sm" style="min-width: 120px;">
                                        <option value="seller" {{ $u->isAdmin() ? '' : 'selected' }}>Pengguna</option>
                                        <option value="admin" {{ $u->isAdmin() ? 'selected' : '' }}>Admin</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-outline-primary">Simpan</button>
                                </form>
                            @endif
                        </td>
                        <td class="small text-muted">{{ $u->created_at ? $u->created_at->format('d M Y') : '-' }}</td>
                        <td class="text-end">
                            @unless($isSelf)
                                <form action="{{ route('admin.users.destroy', $u) }}" method="POST" onsubmit="return confirm('Hapus pengguna ini? Produk miliknya ikut terhapus.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus"><i class="fas fa-trash"></i></button>
                                </form>
                            @endunless
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada pengguna yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-3">{{ $users->links() }}</div>
</div>
@endsection
