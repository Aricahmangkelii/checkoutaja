@extends('layouts.pembeli')

@section('title', 'Tambah Produk')

@push('styles')
<style>
    .btn-primary { --bs-btn-bg: var(--brand); --bs-btn-border-color: var(--brand); --bs-btn-hover-bg: var(--brand-dark); --bs-btn-hover-border-color: var(--brand-dark); --bs-btn-active-bg: var(--brand-dark); --bs-btn-active-border-color: var(--brand-dark); }
    .form-select:focus { border-color: var(--brand); box-shadow: 0 0 0 .2rem rgba(124,34,214,.15); }
    .form-check-input:checked { background-color: var(--brand); border-color: var(--brand); }
</style>
@endpush

@section('content')
<h4 class="fw-bold mb-1">Tambah Produk</h4>
<div class="small text-muted mb-3">Produk akan tampil di katalog CheckoutAja sebagai produk {{ auth()->user()->umkmProfile->nama_umkm }}.</div>

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="box">
    @include('partials.product-form', [
        'action' => route('penjual.produk.store'),
        'method' => 'POST',
        'categories' => $categories,
        'cancelUrl' => route('penjual.produk.index'),
        'product' => null,
    ])
</div>
@endsection
