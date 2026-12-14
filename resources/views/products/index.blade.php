@extends('layouts.app')

@section('content')
<div class="container py-4">
    {{-- 1. HERO SECTION (sama gayanya dengan beranda) --}}
    <style>
        .hero-ungu {
            position: relative; overflow: hidden; color: #fff;
            border-radius: 28px; padding: 3.2rem 3rem 3.4rem;
            background:
                radial-gradient(circle at 85% 95%, rgba(255,255,255,.14) 0%, rgba(255,255,255,0) 45%),
                linear-gradient(135deg, #8B22D0 0%, #7A1FC4 50%, #6A1B9A 100%);
            border: 1px solid rgba(255,255,255,.35);
            box-shadow: 0 20px 50px rgba(106, 27, 154, .28);
        }
        .hero-badge {
            display: inline-flex; align-items: center; gap: .5rem;
            background: rgba(255,255,255,.18); border: 1px solid rgba(255,255,255,.32);
            border-radius: 999px; padding: .5rem 1.1rem; font-size: .9rem; font-weight: 600;
            backdrop-filter: blur(6px);
        }
        .hero-badge i { color: #FFC70A; }
        .hero-judul { font-weight: 700; line-height: 1.12; letter-spacing: -.5px; font-size: clamp(2rem, 4.6vw, 3.3rem); margin: 1.4rem 0 1.2rem; }
        .hero-judul .brand-kuning { display: inline-block; background: linear-gradient(90deg, #FFC700 0%, #FFE27A 100%); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .hero-teks { max-width: 640px; font-size: 1.12rem; line-height: 1.7; color: rgba(255,255,255,.92); margin-bottom: 2rem; }
        .hero-form .form-control, .hero-form .form-select { border: 0; border-radius: 14px; padding: .85rem 1.1rem; }
        .hero-form .form-control:focus, .hero-form .form-select:focus { box-shadow: 0 0 0 .2rem rgba(255,199,10,.45); }
        .hero-btn-cari { width: 100%; border: 0; border-radius: 14px; padding: .85rem 1.2rem; font-weight: 700; background: #FFC70A; color: #25213A; box-shadow: 0 8px 22px rgba(255,199,10,.4); transition: transform .15s; }
        .hero-btn-cari:hover { background: #FFD43B; transform: translateY(-2px); }
        @media (max-width: 575px) { .hero-ungu { padding: 2rem 1.4rem 2.2rem; border-radius: 22px; } }
    </style>

    <section class="hero-ungu mb-4">
        <span class="hero-badge"><i class="fas fa-circle-check"></i> Platform UMKM Terverifikasi</span>

        <h1 class="hero-judul">
            Produk Terkurasi
            <br><span class="brand-kuning">UMKM Terverifikasi Pilihan Kami</span>
        </h1>

        <p class="hero-teks">
            Setiap produk berasal dari UMKM yang telah melewati proses kurasi dan verifikasi ketat agar belanja lebih aman, transparan, dan terpercaya.
        </p>

        <form action="{{ route('products.index') }}" method="GET" class="hero-form row g-2 align-items-center" style="max-width: 900px;">
            @if(request('category'))
                <input type="hidden" name="category" value="{{ request('category') }}">
            @endif
            @if(request('sort'))
                <input type="hidden" name="sort" value="{{ request('sort') }}">
            @endif

            <div class="col-md-6">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-lg"
                       placeholder="Cari produk atau jasa UMKM...">
            </div>
            <div class="col-md-3">
                <select name="province" class="form-select form-select-lg">
                    <option value="">Semua Provinsi</option>
                    @isset($provinces)
                        @foreach($provinces as $prov)
                            <option value="{{ $prov }}" {{ request('province') == $prov ? 'selected' : '' }}>{{ $prov }}</option>
                        @endforeach
                    @endisset
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="hero-btn-cari">Cari</button>
            </div>
        </form>
    </section>

    {{-- 3. SORTING & JUMLAH PRODUK --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div class="btn-group" role="group" aria-label="Urutkan produk">
            <a
                href="{{ route('products.index', array_merge(request()->except('sort', 'page'), ['sort' => 'terbaru'])) }}"
                class="btn btn-sm {{ request('sort', 'terbaru') === 'terbaru' ? 'btn-dark' : 'btn-outline-dark' }}"
            >
                Terbaru
            </a>
            <a
                href="{{ route('products.index', array_merge(request()->except('sort', 'page'), ['sort' => 'terlaris'])) }}"
                class="btn btn-sm {{ request('sort') === 'terlaris' ? 'btn-dark' : 'btn-outline-dark' }}"
            >
                Terlaris
            </a>
            <a
                href="{{ route('products.index', array_merge(request()->except('sort', 'page'), ['sort' => 'harga_terbaik'])) }}"
                class="btn btn-sm {{ request('sort') === 'harga_terbaik' ? 'btn-dark' : 'btn-outline-dark' }}"
            >
                Harga Terbaik
            </a>
        </div>

        <div class="text-muted small">
            Menampilkan {{ $products->count() }} produk
        </div>
    </div>

    {{-- 4. DAFTAR PRODUK --}}
    <div class="row g-4">
        @forelse($products as $product)
            @php
                $primaryImage = isset($product->images) ? ($product->images->where('is_primary', true)->first() ?? $product->images->first()) : null;
                $rawImg = $primaryImage->path ?? $primaryImage->image_path ?? $primaryImage->image ?? $product->image ?? null;
                $imgUrl = $rawImg
                    ? (str_starts_with($rawImg, 'http') ? $rawImg : asset('storage/' . ltrim($rawImg, '/')))
                    : null;
            @endphp

            <div class="col-6 col-md-3">
                <div class="card h-100 border-0 shadow-sm rounded-3 overflow-hidden">
                    <div class="position-relative bg-light" style="height: 180px;">
                        @if($imgUrl)
                            <img src="{{ $imgUrl }}" alt="{{ $product->name }}" class="w-100 h-100 object-fit-cover">
                        @endif
                        <span class="badge bg-success position-absolute top-0 start-0 m-2">Terverifikasi</span>
                    </div>

                    <div class="card-body d-flex flex-column">
                        <div class="small text-muted mb-1">{{ $product->category->name ?? 'UMKM' }}</div>
                        <h6 class="fw-bold mb-2">
                            {{-- stretched-link: seluruh kartu (termasuk foto) bisa diklik menuju halaman detail --}}
                            <a href="{{ route('products.show', $product->id) }}" class="text-decoration-none text-dark stretched-link">
                                {{ $product->name }}
                            </a>
                        </h6>
                        <div class="fw-bold text-primary mt-auto">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </div>
                        @if(!empty($product->city) || !empty($product->province))
                            <div class="small text-muted mt-1">
                                {{ collect([$product->city, $product->province])->filter()->implode(', ') }}
                            </div>
                        @endif

                        {{-- Tombol beli langsung dari katalog (jumlah 1; ubah jumlahnya nanti di keranjang) --}}
                        @if(($product->stock ?? 0) < 1)
                            <button type="button" class="btn btn-secondary btn-sm w-100 fw-semibold mt-3" disabled>Stok Habis</button>
                        @elseif($product->isOwnedBy(auth()->user()))
                            <button type="button" class="btn btn-secondary btn-sm w-100 fw-semibold mt-3" disabled>Produk Anda</button>
                        @elseif(auth()->guest())
                            <a href="{{ route('login') }}" class="btn btn-primary btn-sm w-100 fw-semibold mt-3 position-relative" style="z-index: 2;">
                                <i class="fas fa-right-to-bracket me-1"></i>Masuk untuk Membeli
                            </a>
                        @else
                            <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mt-3 position-relative" style="z-index: 2;">
                                @csrf
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn btn-primary btn-sm w-100 fw-semibold">
                                    <i class="fas fa-cart-plus me-1"></i>Masukkan Keranjang
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-light border text-center py-4 mb-0">
                    Produk belum tersedia atau tidak sesuai filter.
                </div>
            </div>
        @endforelse
    </div>

    @if(method_exists($products, 'links'))
        <div class="mt-4">
            {{ $products->links() }}
        </div>
    @endif
</div>
@endsection