@extends('layouts.app')

@section('content')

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
    .hero-judul { font-weight: 700; line-height: 1.12; letter-spacing: -.5px; font-size: clamp(2.1rem, 5.2vw, 3.7rem); margin: 1.4rem 0 1.2rem; }
    .hero-judul .brand-kuning { display: inline-block; background: linear-gradient(90deg, #FFC700 0%, #FFE27A 100%); -webkit-background-clip: text; background-clip: text; color: transparent; }
    .hero-teks { max-width: 640px; font-size: 1.12rem; line-height: 1.7; color: rgba(255,255,255,.92); margin-bottom: 2rem; }
    .hero-btn { display: inline-flex; align-items: center; gap: .6rem; border-radius: 12px; padding: .85rem 1.5rem; font-weight: 600; text-decoration: none; transition: transform .15s, background .15s; }
    .hero-btn:hover { transform: translateY(-2px); }
    .hero-btn-kuning { background: #FFC70A; color: #25213A; box-shadow: 0 8px 22px rgba(255,199,10,.4); }
    .hero-btn-kuning:hover { background: #FFD43B; color: #25213A; }
    .hero-btn-kaca { background: rgba(255,255,255,.18); border: 1px solid rgba(255,255,255,.32); color: #fff; backdrop-filter: blur(6px); }
    .hero-btn-kaca:hover { background: rgba(255,255,255,.28); color: #fff; }
    #mengapa-bergabung { scroll-margin-top: 230px; }
    @media (max-width: 575px) { .hero-ungu { padding: 2rem 1.4rem 2.2rem; border-radius: 22px; } .hero-btn { width: 100%; justify-content: center; } }
</style>

{{-- ============ HERO ============ --}}
<section class="hero-ungu mb-4">
    <span class="hero-badge"><i class="fas fa-circle-check"></i> Platform UMKM Terverifikasi</span>

    <h1 class="hero-judul">
        Buat Produkmu Lebih Dekat dengan Pembelimu
        <br><span class="brand-kuning">Checkoutaja.com</span>
    </h1>

    <p class="hero-teks">
        Kami adalah platform perdagangan UMKM yang dikurasi dan diverifikasi.
        Setiap penjual melalui proses seleksi ketat untuk memastikan Anda berbelanja dengan aman dan nyaman.
    </p>

    <div class="d-flex flex-wrap gap-3">
        <a href="#mengapa-bergabung" class="hero-btn hero-btn-kuning">
            Pelajari Lebih Lanjut <i class="fas fa-chevron-down"></i>
        </a>
        <a href="https://wa.me/{{ config('services.whatsapp.admin') }}?text={{ urlencode('Halo Admin CheckoutAja, saya ingin tahu panduan bergabung sebagai UMKM.') }}"
           target="_blank" rel="noopener" class="hero-btn hero-btn-kaca">
            Lihat Panduan
        </a>
        <a href="{{ route('products.index') }}" class="hero-btn hero-btn-kaca">
            Lihat Produk Terkurasi <i class="fas fa-chevron-right"></i>
        </a>
    </div>
</section>

{{-- ============ MENGAPA UMKM PERLU BERGABUNG ============ --}}
<section class="text-center py-5" id="mengapa-bergabung">
    <span class="badge-segmen badge-ungu-muda">Untuk UMKM</span>
    <h2 class="fw-bold mb-3" style="font-size: 2.2rem;">Mengapa UMKM Perlu Bergabung?</h2>
    <p class="text-muted mx-auto mb-5" style="max-width: 640px; font-size: 1.05rem;">
        Bukan sekadar tempat berjualan. Kami membantu UMKM membangun kepercayaan dan mendapatkan pembeli yang lebih baik.
    </p>

    <div class="row g-4 text-start">
        <div class="col-md-4">
            <div class="why-card">
                <div class="why-icon"><i class="fas fa-shield-halved"></i></div>
                <h5 class="fw-bold mb-2">Verifikasi Resmi</h5>
                <p class="text-muted mb-0">UMKM Anda akan melalui proses kurasi oleh admin. Pembeli tahu bahwa toko Anda telah terverifikasi dan terpercaya.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="why-card">
                <div class="why-icon"><i class="fas fa-arrow-trend-up"></i></div>
                <h5 class="fw-bold mb-2">Meningkatkan Kepercayaan</h5>
                <p class="text-muted mb-0">Status terverifikasi membuat pembeli lebih percaya diri berbelanja, meningkatkan konversi penjualan Anda.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="why-card">
                <div class="why-icon"><i class="fas fa-users"></i></div>
                <h5 class="fw-bold mb-2">Pasar Lebih Berkualitas</h5>
                <p class="text-muted mb-0">Dapatkan akses ke pembeli yang mencari produk berkualitas, bukan hanya mencari harga murah.</p>
            </div>
        </div>
    </div>
</section>

{{-- ============ UNTUK PEMBELI: KENAPA BELANJA DENGAN TENANG ============ --}}
<style>
    .badge-segmen { display: inline-block; padding: .4rem 1.1rem; border-radius: 999px; font-size: .85rem; font-weight: 600; margin-bottom: 1rem; }
    .badge-kuning { background: #FDF0CF; color: #25213A; }
    .badge-ungu-muda { background: #EDE4FB; color: #6D28D9; }
    .fitur-icon { width: 64px; height: 64px; border-radius: 16px; background: #6D28D9; color: #fff; display: inline-flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 1.1rem; box-shadow: 0 8px 18px rgba(109,40,217,.25); }
    #untuk-pembeli { scroll-margin-top: 230px; }
</style>

<section class="text-center py-5" id="untuk-pembeli">
    <span class="badge-segmen badge-kuning">Untuk Pembeli</span>
    <h2 class="fw-bold mb-3" style="font-size: 2.2rem;">Kenapa Anda Bisa Belanja dengan Tenang?</h2>
    <p class="text-muted mx-auto mb-5" style="max-width: 640px; font-size: 1.05rem;">
        Kami memastikan setiap transaksi Anda aman dan setiap penjual telah melewati verifikasi ketat.
    </p>

    <div class="row g-4">
        <div class="col-6 col-md-3">
            <div class="fitur-icon"><i class="far fa-circle-check"></i></div>
            <h6 class="fw-bold mb-1">UMKM Terkurasi</h6>
            <p class="text-muted small mb-0 mx-auto" style="max-width: 220px;">Setiap penjual telah diverifikasi oleh admin kami</p>
        </div>
        <div class="col-6 col-md-3">
            <div class="fitur-icon"><i class="far fa-eye"></i></div>
            <h6 class="fw-bold mb-1">Produk Terpantau</h6>
            <p class="text-muted small mb-0 mx-auto" style="max-width: 220px;">Kualitas produk dijaga dan dipantau secara berkala</p>
        </div>
        <div class="col-6 col-md-3">
            <div class="fitur-icon"><i class="fas fa-lock"></i></div>
            <h6 class="fw-bold mb-1">Transaksi Aman</h6>
            <p class="text-muted small mb-0 mx-auto" style="max-width: 220px;">Sistem pembayaran yang transparan dan terpercaya</p>
        </div>
        <div class="col-6 col-md-3">
            <div class="fitur-icon"><i class="fas fa-clipboard-check"></i></div>
            <h6 class="fw-bold mb-1">Pesanan Terlacak</h6>
            <p class="text-muted small mb-0 mx-auto" style="max-width: 220px;">Monitoring pesanan dari awal sampai produk diterima</p>
        </div>
    </div>
</section>

{{-- ============ PRODUK (partial dipakai 2x) ============ --}}
@php
    $renderCard = function ($product) {
        $raw = optional($product->primaryImage)->image;
        $img = $raw
            ? (str_starts_with($raw, 'http') ? $raw : asset('storage/' . ltrim($raw, '/')))
            : 'data:image/svg+xml;utf8,' . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" width="300" height="180"><rect width="100%" height="100%" fill="#F1EEF7"/><text x="50%" y="50%" fill="#9B96AD" font-family="sans-serif" font-size="14" text-anchor="middle">Belum ada foto</text></svg>');
        return compact('img');
    };
@endphp

@foreach([['Produk Terbaru', $latestProducts ?? collect()], ['Produk Terlaris', $popularProducts ?? collect()]] as [$judul, $daftar])
    @if($daftar->count())
        {{-- PERUBAHAN: bagian "Produk Terbaru" diberi penanda id="produk" --}}
        <section class="mb-5" @if($judul === 'Produk Terbaru') id="produk" @endif style="scroll-margin-top: 210px;">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold mb-0">{{ $judul }}</h3>
                <a href="{{ route('products.index', $judul === 'Produk Terlaris' ? ['sort' => 'terlaris'] : []) }}"
                   class="text-primary-custom text-decoration-none fw-semibold">Lihat Semua <i class="fas fa-arrow-right ms-1"></i></a>
            </div>
            <div class="row g-4">
                @foreach($daftar as $product)
                    @php $img = $renderCard($product)['img']; @endphp
                    <div class="col-6 col-md-3">
                        <a href="{{ route('products.show', $product->id) }}" class="text-decoration-none">
                            <div class="card h-100 overflow-hidden">
                                <div class="position-relative">
                                    <img src="{{ $img }}" class="card-img-top" alt="{{ $product->name }}" style="height:180px; object-fit:cover;">
                                    <span class="badge bg-success position-absolute top-0 start-0 m-2"><i class="fas fa-circle-check me-1"></i>Terverifikasi</span>
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <small class="text-muted mb-1">{{ $product->category->name ?? 'UMKM' }}</small>
                                    <h6 class="card-title fw-bold text-dark text-truncate">{{ $product->name }}</h6>
                                    <p class="text-primary-custom fw-bold mb-2">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                    <small class="text-muted mt-auto"><i class="fas fa-store me-1"></i>{{ $product->user->name ?? 'UMKM' }}</small>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
@endforeach

@if(($latestProducts ?? collect())->isEmpty())
    <div class="alert alert-light border text-center py-4">Belum ada produk. Jalankan <code>php artisan db:seed</code> atau tambahkan produk dari dashboard admin.</div>
@endif

{{-- ============ CTA ============ --}}
@guest
<section class="text-center text-white p-5 rounded-4 mb-4" style="background: linear-gradient(135deg, #6D28D9, #A855F7);">
    <h3 class="fw-bold mb-2">Punya usaha? Gabung bersama kami</h3>
    <p class="mb-4 opacity-75">Daftar, lewati kurasi admin, dan dapatkan lencana Terverifikasi untuk toko Anda.</p>
    <a href="{{ route('register') }}" class="btn btn-light btn-lg fw-semibold px-4 rounded-3" style="color:#6D28D9;">Daftar Sekarang</a>
</section>
@endguest

@endsection