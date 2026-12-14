@extends('layouts.admin')

@section('title', 'Tambah Produk')
@section('heading', 'Tambah Produk')

@section('content')
<div class="panel p-3 p-lg-4">
    <h2 class="panel-title h6 mb-3">Produk baru</h2>
    @include('partials.product-form', [
        'action' => route('admin.products.store'),
        'method' => 'POST',
        'categories' => $categories,
        'cancelUrl' => route('admin.products.index'),
        'product' => null,
    ])
</div>
@endsection
