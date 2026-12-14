@extends('layouts.admin')

@section('title', 'Edit Produk')
@section('heading', 'Edit Produk')

@section('content')
<div class="panel p-3 p-lg-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h2 class="panel-title h6">{{ $product->name }}</h2>
        <span class="small text-muted">Pemilik: {{ $product->user->name ?? '-' }}{{ $product->user && $product->user->isAdmin() ? ' (Admin)' : '' }}</span>
    </div>
    @include('partials.product-form', [
        'action' => route('admin.products.update', $product),
        'method' => 'PUT',
        'categories' => $categories,
        'cancelUrl' => route('admin.products.index'),
        'product' => $product,
    ])
</div>
@endsection
