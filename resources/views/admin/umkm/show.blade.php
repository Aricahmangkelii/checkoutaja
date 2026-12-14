@extends('layouts.admin')

@section('title', 'Tinjau UMKM')
@section('heading', 'Tinjau Pendaftaran UMKM')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.umkm.index') }}" class="text-decoration-none small"><i class="fas fa-arrow-left me-1"></i>Kembali ke daftar</a>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="panel p-3 p-lg-4">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                <div>
                    <h2 class="panel-title h5 mb-1">{{ $umkm->nama_umkm }}</h2>
                    <div class="small text-muted">Terdaftar {{ $umkm->created_at->format('d M Y H:i') }}</div>
                </div>
                <span class="badge {{ $umkm->statusBadge() }} fs-6">{{ $umkm->status }}</span>
            </div>

            <dl class="row mb-0 small">
                <dt class="col-sm-4 text-muted fw-normal">Kategori</dt>
                <dd class="col-sm-8 fw-semibold">{{ $umkm->category->name ?? '-' }}</dd>

                <dt class="col-sm-4 text-muted fw-normal">Nama pemilik</dt>
                <dd class="col-sm-8 fw-semibold">{{ $umkm->nama_pemilik }}</dd>

                <dt class="col-sm-4 text-muted fw-normal">HP / WhatsApp</dt>
                <dd class="col-sm-8 fw-semibold">
                    {{ $umkm->phone }}
                    <a href="https://wa.me/{{ $umkm->phone }}" target="_blank" rel="noopener" class="ms-1 text-decoration-none"><i class="fab fa-whatsapp text-success"></i></a>
                </dd>

                <dt class="col-sm-4 text-muted fw-normal">Akun</dt>
                <dd class="col-sm-8 fw-semibold">{{ $umkm->user->name ?? '-' }} <span class="text-muted fw-normal">({{ $umkm->user->email ?? '-' }})</span></dd>

                <dt class="col-sm-4 text-muted fw-normal">Alamat</dt>
                <dd class="col-sm-8 fw-semibold">{{ $umkm->alamat }}</dd>

                <dt class="col-sm-4 text-muted fw-normal">Wilayah</dt>
                <dd class="col-sm-8 fw-semibold">Kel. {{ $umkm->kelurahan }}, Kec. {{ $umkm->kecamatan }}, {{ $umkm->kota }}, {{ $umkm->provinsi }}</dd>

                <dt class="col-sm-4 text-muted fw-normal">Jumlah produk</dt>
                <dd class="col-sm-8 fw-semibold mb-0">{{ $productCount }}</dd>
            </dl>

            @if($umkm->diverifikasi_pada)
                <hr>
                <div class="small text-muted">
                    Terakhir diverifikasi {{ $umkm->diverifikasi_pada->format('d M Y H:i') }}.
                    @if($umkm->catatan)
                        <div class="mt-2 p-2 rounded" style="background: var(--brand-soft); color: #3b2a66;"><strong>Catatan:</strong> {{ $umkm->catatan }}</div>
                    @endif
                </div>
            @endif
        </div>
    </div>

    <div class="col-lg-5">
        <div class="panel p-3 p-lg-4">
            <h2 class="panel-title h6 mb-3">Keputusan verifikasi</h2>

            @if($umkm->status !== 'Disetujui')
                <form action="{{ route('admin.umkm.status', $umkm) }}" method="POST" class="mb-3">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="Disetujui">
                    <button type="submit" class="btn btn-success w-100 fw-semibold" onclick="return confirm('Setujui UMKM ini? Pemilik akan bisa menambah dan mengelola produk.')">
                        <i class="fas fa-circle-check me-1"></i>Setujui UMKM
                    </button>
                </form>
            @endif

            @if($umkm->status !== 'Ditolak')
                <form action="{{ route('admin.umkm.status', $umkm) }}" method="POST" class="mb-3">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="Ditolak">
                    <label for="catatan" class="form-label small fw-semibold">Alasan penolakan <span class="text-muted fw-normal">(wajib bila menolak)</span></label>
                    <textarea id="catatan" name="catatan" rows="3" maxlength="1000" class="form-control mb-2" placeholder="Contoh: Alamat belum lengkap, mohon cantumkan nomor jalan.">{{ old('catatan') }}</textarea>
                    <button type="submit" class="btn btn-outline-danger w-100 fw-semibold" onclick="return confirm('Tolak pendaftaran UMKM ini?')">
                        <i class="fas fa-circle-xmark me-1"></i>{{ $umkm->status === 'Disetujui' ? 'Cabut Persetujuan' : 'Tolak UMKM' }}
                    </button>
                </form>
            @endif

            @if($umkm->status !== 'Menunggu')
                <form action="{{ route('admin.umkm.status', $umkm) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="Menunggu">
                    <button type="submit" class="btn btn-outline-secondary w-100">Kembalikan ke Menunggu</button>
                </form>
            @endif

            @if($umkm->status === 'Disetujui')
                <div class="small text-muted mt-3"><i class="fas fa-circle-info me-1"></i>Mencabut persetujuan akan menonaktifkan semua produk milik penjual ini.</div>
            @endif
        </div>
    </div>
</div>
@endsection
