@extends('layouts.pembeli')

@section('title', 'Pendaftaran Penjual UMKM')

@section('content')
<h4 class="fw-bold mb-1">Pendaftaran Penjual UMKM</h4>
<div class="small text-muted mb-3">Daftarkan UMKM Anda untuk mulai berjualan di CheckoutAja</div>

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if($umkm)
    <div class="box mb-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div>
            <div class="small text-muted">Status pendaftaran</div>
            <span class="badge {{ $umkm->statusBadge() }} fs-6">{{ $umkm->status }}</span>
        </div>
        <div class="small text-muted">Anda dapat memperbarui data UMKM di bawah ini kapan saja.</div>
    </div>
@endif

<form method="POST" action="{{ route('umkm.store') }}">
    @csrf

    <div class="box mb-3">
        <div class="mb-3">
            <label for="nama_umkm" class="form-label small fw-semibold">Nama UMKM <span class="text-danger">*</span></label>
            <input type="text" id="nama_umkm" name="nama_umkm" value="{{ old('nama_umkm', $umkm->nama_umkm ?? '') }}"
                   class="form-control" maxlength="255" placeholder="Contoh: Warung Makan Bu Siti" required>
        </div>

        <div class="mb-3">
            <label for="category_id" class="form-label small fw-semibold">Kategori UMKM <span class="text-danger">*</span></label>
            <select id="category_id" name="category_id" class="form-select" required>
                <option value="">Pilih Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(old('category_id', $umkm->category_id ?? null) == $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="nama_pemilik" class="form-label small fw-semibold">Nama Pemilik <span class="text-danger">*</span></label>
            <input type="text" id="nama_pemilik" name="nama_pemilik" value="{{ old('nama_pemilik', $umkm->nama_pemilik ?? $user->name) }}"
                   class="form-control" maxlength="255" placeholder="Nama lengkap pemilik UMKM" required>
        </div>

        <div class="mb-3">
            <label for="phone" class="form-label small fw-semibold">Nomor HP/WhatsApp <span class="text-danger">*</span></label>
            <input type="text" id="phone" name="phone" value="{{ old('phone', $umkm->phone ?? $user->phone) }}"
                   class="form-control" placeholder="08123456789" required>
        </div>

        <div class="mb-3">
            <label for="alamat" class="form-label small fw-semibold">Alamat Lengkap UMKM <span class="text-danger">*</span></label>
            <textarea id="alamat" name="alamat" rows="3" maxlength="1000" class="form-control"
                      placeholder="Contoh: Jl. Soekarno Hatta No. 10, RT 02/RW 05" required>{{ old('alamat', $umkm->alamat ?? '') }}</textarea>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <label for="kelurahan" class="form-label small fw-semibold">Kelurahan <span class="text-danger">*</span></label>
                <input type="text" id="kelurahan" name="kelurahan" value="{{ old('kelurahan', $umkm->kelurahan ?? '') }}" class="form-control" maxlength="100" required>
            </div>
            <div class="col-md-6">
                <label for="kecamatan" class="form-label small fw-semibold">Kecamatan <span class="text-danger">*</span></label>
                <input type="text" id="kecamatan" name="kecamatan" value="{{ old('kecamatan', $umkm->kecamatan ?? '') }}" class="form-control" maxlength="100" required>
            </div>
            <div class="col-md-6">
                <label for="kota" class="form-label small fw-semibold">Kota/Kabupaten <span class="text-danger">*</span></label>
                <input type="text" id="kota" name="kota" value="{{ old('kota', $umkm->kota ?? '') }}" class="form-control" maxlength="100" required>
            </div>
            <div class="col-md-6">
                <label for="provinsi" class="form-label small fw-semibold">Provinsi <span class="text-danger">*</span></label>
                <input type="text" id="provinsi" name="provinsi" value="{{ old('provinsi', $umkm->provinsi ?? '') }}" class="form-control" maxlength="100" required>
            </div>
        </div>
    </div>

    <button type="submit" class="btn btn-brand px-4 py-2">
        {{ $umkm ? 'Simpan Perubahan' : 'Daftar Sebagai Penjual' }}
    </button>
</form>
@endsection
