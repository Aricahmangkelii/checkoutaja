@extends('layouts.pembeli')

@section('title', 'Profil Saya')

@section('content')
<h4 class="fw-bold mb-1">Profil Saya</h4>
<div class="small text-muted mb-3">Perbarui data akun Anda. Data ini dipakai untuk mengisi form checkout otomatis.</div>

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('pembeli.profil.update') }}">
    @csrf
    @method('PUT')

    <div class="box mb-3">
        <div class="fw-semibold mb-3">Data Diri</div>

        <div class="mb-3">
            <label for="name" class="form-label small fw-semibold">Nama Lengkap</label>
            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" class="form-control" maxlength="255" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label small fw-semibold">Email</label>
            <input type="email" id="email" value="{{ $user->email }}" class="form-control" disabled>
        </div>
        <div class="mb-3">
            <label for="phone" class="form-label small fw-semibold">No. WhatsApp</label>
            <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control" placeholder="Contoh: 081234567890">
        </div>
        <div>
            <label for="address" class="form-label small fw-semibold">Alamat Pengiriman</label>
            <textarea id="address" name="address" rows="3" maxlength="1000" class="form-control" placeholder="Jalan, nomor rumah, RT/RW, kelurahan, kecamatan, kota, kode pos">{{ old('address', $user->address) }}</textarea>
        </div>
    </div>

    <div class="box mb-3">
        <div class="fw-semibold mb-1">Ganti Password</div>
        <div class="small text-muted mb-3">Kosongkan bagian ini kalau tidak ingin mengganti password.</div>

        <div class="mb-3">
            <label for="current_password" class="form-label small fw-semibold">Password Saat Ini</label>
            <input type="password" id="current_password" name="current_password" class="form-control" autocomplete="current-password">
        </div>
        <div class="row g-3">
            <div class="col-md-6">
                <label for="password" class="form-label small fw-semibold">Password Baru</label>
                <input type="password" id="password" name="password" class="form-control" autocomplete="new-password">
            </div>
            <div class="col-md-6">
                <label for="password_confirmation" class="form-label small fw-semibold">Ulangi Password Baru</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" autocomplete="new-password">
            </div>
        </div>
    </div>

    <button type="submit" class="btn btn-brand px-4 py-2">Simpan Perubahan</button>
</form>
@endsection