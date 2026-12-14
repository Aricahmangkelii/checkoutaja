@extends('layouts.app')

@section('content')
@php
    $stock = $product->stock ?? 0;
    $ratingAvg = number_format($product->rating_avg ?? 0, 1);
    $ratingCount = $product->rating_count ?? 0;
    $mainImage = $product->images->first();
    // image_url sudah menangani kolom `image` / `path` dan URL luar (http) maupun file di storage.
    $mainImageUrl = optional($mainImage)->image_url;
    $locationText = collect([$product->city, $product->province])->filter()->implode(', ');
@endphp

<div class="container py-4">
    <div class="mb-3">
        {{-- PERUBAHAN: kembali ke bagian Produk di Beranda --}}
        <a href="{{ route('home') }}#produk" class="text-decoration-none small">← Kembali ke Produk</a>
    </div>

    <div class="row g-4 bg-white p-4 rounded-4 shadow-sm border">
        <div class="col-md-5">
            <div class="position-relative bg-light rounded-3 d-flex align-items-center justify-content-center" style="height: 320px; overflow: hidden;">
                @if($mainImageUrl)
                    <img src="{{ $mainImageUrl }}" alt="{{ $product->name }}" class="w-100 h-100" style="object-fit: cover;">
                @else
                    <span class="text-muted">Belum Ada Foto Produk</span>
                @endif
                <span class="badge bg-success position-absolute top-0 start-0 m-3">UMKM Terverifikasi</span>
            </div>

            @if($product->images->count() > 1)
                <div class="d-flex gap-2 mt-3 flex-wrap">
                    @foreach($product->images as $img)
                        @php
                            $thumbUrl = $img->image_url;
                        @endphp
                        <img src="{{ $thumbUrl }}" alt="{{ $product->name }}" class="rounded border" style="width: 64px; height: 64px; object-fit: cover;">
                    @endforeach
                </div>
            @endif
        </div>

        <div class="col-md-7">
            <span class="badge bg-light text-dark border mb-2">{{ $product->category->name ?? 'Produk UMKM' }}</span>
            <h2 class="fw-bold mb-2">{{ $product->name }}</h2>

            <div class="d-flex align-items-center gap-3 small text-muted mb-3">
                <span>★ {{ $ratingAvg }} ({{ $ratingCount }} ulasan)</span>
                <span>·</span>
                <span>Stok tersedia: <strong class="text-dark">{{ $stock }}</strong></span>
                @if($stock > 0 && $stock <= 5)
                    <span class="badge bg-warning text-dark">⚠️ Stok Terbatas</span>
                @endif
            </div>

            <div class="p-3 bg-light rounded-3 mb-3">
                <div class="text-muted small">Harga Produk</div>
                <div class="fs-3 fw-bold text-primary">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
            </div>

            <div class="mb-3 small">
                <div class="mb-1"><strong>Toko / UMKM:</strong> {{ $product->user->name ?? 'UMKM Terkurasi' }}</div>
                <div><strong>Lokasi:</strong> {{ $locationText !== '' ? $locationText : 'Indonesia' }}</div>
            </div>

            <hr>

            <h6 class="fw-bold">Deskripsi Produk</h6>
            <p class="text-secondary mb-4">{{ $product->description ?? 'Produk UMKM terkurasi yang telah melewati proses seleksi.' }}</p>

            @if($product->isOwnedBy(auth()->user()))
                <div class="alert alert-info mb-0">
                    <i class="fas fa-circle-info me-1"></i>{{ \App\Models\Product::OWN_PRODUCT_MESSAGE }}
                </div>
            @elseif(! $product->is_active)
                <button type="button" class="btn btn-secondary w-100 fw-semibold" disabled>Produk Sedang Tidak Dijual</button>
            @elseif($stock > 0)
                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="row g-2 align-items-end">
                    @csrf
                    <div class="col-4 col-sm-3">
                        <label for="quantity" class="form-label fw-semibold small">Jumlah</label>
                        <input type="number" name="quantity" id="quantity" value="1" min="1" max="{{ $stock }}" class="form-control">
                    </div>
                    <div class="col-8 col-sm-9 d-grid">
                        <button type="submit" class="btn btn-primary fw-semibold">
                            Beli Sekarang / Masukkan Keranjang
                        </button>
                    </div>
                </form>
            @else
                <button type="button" class="btn btn-secondary w-100 fw-semibold" disabled>Stok Habis</button>
            @endif
        </div>
    </div>
</div>
@endsection