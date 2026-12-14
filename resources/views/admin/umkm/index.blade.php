@extends('layouts.admin')

@section('title', 'Verifikasi UMKM')
@section('heading', 'Verifikasi UMKM')

@section('content')
{{-- Ringkasan status --}}
<div class="row g-3 mb-3">
    @foreach(['Menunggu' => ['fa-hourglass-half', 'Menunggu verifikasi'], 'Disetujui' => ['fa-circle-check', 'Disetujui'], 'Ditolak' => ['fa-circle-xmark', 'Ditolak']] as $st => $meta)
        <div class="col-12 col-md-4">
            <a href="{{ route('admin.umkm.index', ['status' => $st]) }}" class="text-decoration-none text-reset">
                <div class="stat-card d-flex align-items-center gap-3">
                    <div class="stat-icon"><i class="fas {{ $meta[0] }}"></i></div>
                    <div>
                        <div class="stat-label">{{ $meta[1] }}</div>
                        <div class="stat-value">{{ $counts[$st] }}</div>
                    </div>
                </div>
            </a>
        </div>
    @endforeach
</div>

<div class="panel mb-3 p-3">
    <form method="GET" action="{{ route('admin.umkm.index') }}" class="row g-2 align-items-end">
        <div class="col-12 col-md-6">
            <label class="form-label small fw-semibold mb-1">Cari UMKM</label>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nama UMKM, pemilik, atau email...">
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label small fw-semibold mb-1">Status</label>
            <select name="status" class="form-select">
                <option value="">Semua</option>
                @foreach(\App\Models\UmkmProfile::STATUSES as $st)
                    <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-md-3 d-flex gap-2">
            <button class="btn btn-primary flex-grow-1" type="submit"><i class="fas fa-magnifying-glass"></i></button>
            <a href="{{ route('admin.umkm.index') }}" class="btn btn-outline-secondary" title="Reset"><i class="fas fa-rotate-left"></i></a>
        </div>
    </form>
</div>

<div class="panel">
    <div class="p-3 p-lg-4 pb-2">
        <h2 class="panel-title h6">Pendaftaran Penjual UMKM <span class="text-muted fw-normal">({{ $umkms->total() }})</span></h2>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr><th>UMKM</th><th>Pemilik</th><th>Kategori</th><th>Lokasi</th><th>Daftar</th><th>Status</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($umkms as $u)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $u->nama_umkm }}</div>
                            <div class="small text-muted">{{ $u->user->email ?? '-' }}</div>
                        </td>
                        <td class="small">{{ $u->nama_pemilik }}<br><span class="text-muted">{{ $u->phone }}</span></td>
                        <td class="small">{{ $u->category->name ?? '-' }}</td>
                        <td class="small">{{ $u->kota }}, {{ $u->provinsi }}</td>
                        <td class="small text-muted">{{ $u->created_at->format('d M Y') }}</td>
                        <td><span class="badge {{ $u->statusBadge() }}">{{ $u->status }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('admin.umkm.show', $u) }}" class="btn btn-sm btn-outline-primary">
                                {{ $u->status === 'Menunggu' ? 'Tinjau' : 'Detail' }}
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada pendaftaran UMKM yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-3">{{ $umkms->links() }}</div>
</div>
@endsection
