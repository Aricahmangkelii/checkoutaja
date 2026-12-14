@extends('layouts.app')

@section('title', 'Keranjang - CheckoutAja')

@section('content')
<h2 class="fw-bold mb-4"><i class="fas fa-shopping-cart text-primary-custom me-2"></i>Keranjang Belanja</h2>

@if($items->isEmpty())
    <div class="card p-5 bg-white shadow-sm text-center">
        <div class="mb-3 text-muted" style="font-size: 2.5rem;"><i class="fas fa-basket-shopping"></i></div>
        <h5 class="fw-bold">Keranjang Anda masih kosong</h5>
        <p class="text-muted">Yuk, temukan produk UMKM favorit Anda.</p>
        <div><a href="{{ route('products.index') }}" class="btn btn-primary-custom px-4">Lihat Katalog</a></div>
    </div>
@else
    @php
        $total = $items->sum(fn ($item) => $item->product->price * $item->quantity);
        $hasProblems = count($problems) > 0;
    @endphp

    @if($hasProblems)
        <div class="alert alert-warning">
            <i class="fas fa-triangle-exclamation me-1"></i>
            Ada produk di keranjang yang tidak bisa dibeli. Hapus atau sesuaikan produk bertanda merah sebelum melanjutkan ke checkout.
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card p-3 p-lg-4 bg-white shadow-sm">
                @foreach($items as $item)
                    @php
                        $product = $item->product;
                        $imgUrl = optional($product->primaryImage)->image_url;
                        $problem = $problems[$item->id] ?? null;
                    @endphp
                    <div class="d-flex flex-wrap align-items-center gap-3 py-3 {{ ! $loop->last ? 'border-bottom' : '' }}">
                        @if($imgUrl)
                            <img src="{{ $imgUrl }}" alt="{{ $product->name }}" style="width:72px;height:72px;object-fit:cover;border-radius:12px;">
                        @else
                            <div class="d-flex align-items-center justify-content-center flex-shrink-0" style="width:72px;height:72px;border-radius:12px;background:#F4EFFC;color:#6D28D9;"><i class="fas fa-image"></i></div>
                        @endif

                        <div class="flex-grow-1" style="min-width: 180px;">
                            <a href="{{ route('products.show', $product->id) }}" class="fw-semibold text-decoration-none text-dark">{{ $product->name }}</a>
                            <div class="small text-muted">{{ $product->user->name ?? 'UMKM' }} &middot; Stok {{ $product->stock }}</div>
                            <div class="fw-semibold text-primary-custom">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                            @if($problem)
                                <div class="small text-danger mt-1"><i class="fas fa-circle-exclamation me-1"></i>{{ $problem }}</div>
                            @endif
                        </div>

                        <form action="{{ route('cart.update', $item) }}" method="POST" class="d-flex gap-1">
                            @csrf
                            @method('PATCH')
                            <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ max(1, $product->stock) }}" class="form-control form-control-sm" style="width: 78px;">
                            <button type="submit" class="btn btn-sm btn-outline-secondary">Ubah</button>
                        </form>

                        <div class="fw-bold text-end" style="min-width: 110px;">Rp {{ number_format($product->price * $item->quantity, 0, ',', '.') }}</div>

                        <form action="{{ route('cart.remove', $item) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card p-4 bg-white shadow-sm">
                <h5 class="fw-bold mb-3">Ringkasan</h5>
                <div class="d-flex justify-content-between mb-2"><span class="text-muted">Jumlah produk</span><span>{{ $items->sum('quantity') }}</span></div>
                <hr>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted">Total</span>
                    <span class="fs-5 fw-bold text-primary-custom">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
                @if($hasProblems)
                    <button type="button" class="btn btn-secondary w-100 py-2 fw-semibold" disabled>Perbaiki keranjang dulu</button>
                @else
                    <a href="{{ route('checkout.index') }}" class="btn btn-primary-custom w-100 py-2 fw-semibold">Lanjut ke Checkout</a>
                @endif
            </div>
        </div>
    </div>
@endif
@endsection
