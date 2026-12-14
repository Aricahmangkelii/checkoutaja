@extends('layouts.app')

@section('title', 'Panduan Penggunaan - CheckoutAja')

@section('content')
<style>
    .pg-hero { background: linear-gradient(135deg, #E9DDF9 0%, #FFFFFF 100%); border: 1px solid #ECE9F3; border-radius: 20px; padding: 2.5rem 2rem; }
    .pg-hero .badge-soft { background: var(--brand-soft); color: var(--brand); font-weight: 600; border-radius: 999px; padding: .4rem .9rem; font-size: .85rem; }
    .pg-nav { position: sticky; top: 150px; z-index: 10; }
    .pg-nav .nav-link { color: #4a4560; font-weight: 500; border-radius: 10px; padding: .45rem 1rem; }
    .pg-nav .nav-link:hover { background: #F4EFFC; color: var(--brand); }
    .pg-section { scroll-margin-top: 170px; }
    .pg-label { color: var(--brand); font-weight: 600; font-size: .85rem; text-transform: uppercase; letter-spacing: .5px; }
    .step-card { background: #fff; border: 1px solid #ECE9F3; border-radius: 16px; padding: 1.5rem; height: 100%; }
    .step-no { width: 40px; height: 40px; border-radius: 12px; background: var(--brand); color: #fff; font-weight: 700; display: flex; align-items: center; justify-content: center; margin-bottom: 1rem; }
    .pg-list { list-style: none; padding: 0; margin: 0; }
    .pg-list li { background: #fff; border: 1px solid #ECE9F3; border-radius: 12px; padding: .85rem 1.1rem; margin-bottom: .6rem; }
    .pg-list li i { color: var(--brand); width: 22px; }
    .pg-list a { color: var(--brand); font-weight: 600; text-decoration: none; }
    .pg-list a:hover { text-decoration: underline; }
    .pg-note { background: var(--brand-soft); border-radius: 14px; padding: 1rem 1.25rem; color: #3b2a66; }
    .accordion-item { border: 1px solid #ECE9F3 !important; border-radius: 12px !important; overflow: hidden; margin-bottom: .6rem; }
    .accordion-button:not(.collapsed) { background: var(--brand-soft); color: var(--brand-dark); box-shadow: none; }
    .accordion-button:focus { box-shadow: 0 0 0 .2rem rgba(109,40,217,.15); }
</style>

{{-- Hero --}}
<section class="pg-hero mb-4">
    <span class="badge-soft"><i class="fas fa-book-open me-1"></i> Panduan Lengkap Penggunaan</span>
    <h1 class="fw-bold mt-3 mb-2">Semua cara pakai CheckoutAja dalam satu halaman</h1>
    <p class="text-muted mb-4" style="max-width: 720px;">
        Panduan ini dibuat untuk pembeli dan admin. Isinya mencakup cara masuk, mencari produk, memakai keranjang,
        checkout, memantau pesanan, hingga mengelola produk dan pesanan lewat panel admin.
    </p>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('home') }}" class="btn btn-outline-secondary rounded-3"><i class="fas fa-house me-1"></i> Kembali ke Beranda</a>
        <a href="{{ route('products.index') }}" class="btn btn-daftar"><i class="fas fa-magnifying-glass me-1"></i> Coba Cari Produk</a>
        <a href="#pembeli" class="btn btn-outline-primary rounded-3" style="border-color: var(--brand); color: var(--brand);">Lihat Panduan Pembeli</a>
    </div>
</section>

{{-- Navigasi bagian --}}
<nav class="pg-nav nav flex-wrap gap-1 mb-4 bg-white border rounded-4 p-2" aria-label="Bagian panduan">
    <a class="nav-link" href="#dasar">Dasar penggunaan</a>
    <a class="nav-link" href="#pembeli">Pembeli</a>
    <a class="nav-link" href="#admin">Admin</a>
    <a class="nav-link" href="#faq">FAQ</a>
</nav>

{{-- Dasar penggunaan --}}
<section id="dasar" class="pg-section mb-5">
    <div class="pg-label mb-1">Dasar Penggunaan</div>
    <h2 class="fw-bold mb-4">Mulai dari alur paling dasar</h2>
    <div class="row g-3">
        <div class="col-md-6 col-lg-4">
            <div class="step-card">
                <div class="step-no">1</div>
                <h5 class="fw-bold">Masuk atau daftar</h5>
                <p class="text-muted mb-0">Gunakan akun biasa atau masuk lewat Google. Setelah masuk, menu yang tampil menyesuaikan peran akun Anda.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="step-card">
                <div class="step-no">2</div>
                <h5 class="fw-bold">Cari produk</h5>
                <p class="text-muted mb-0">Pakai kotak pencarian di header untuk nama produk, toko, atau kategori. Bar kategori membantu menyaring produk lebih cepat.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="step-card">
                <div class="step-no">3</div>
                <h5 class="fw-bold">Buka detail produk</h5>
                <p class="text-muted mb-0">Cek foto, harga, stok, dan deskripsi sebelum menambahkan barang ke keranjang.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="step-card">
                <div class="step-no">4</div>
                <h5 class="fw-bold">Tambah ke keranjang</h5>
                <p class="text-muted mb-0">Setelah yakin, simpan produk ke keranjang untuk mengatur jumlah dan memeriksa total belanja.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="step-card">
                <div class="step-no">5</div>
                <h5 class="fw-bold">Checkout dan pantau pesanan</h5>
                <p class="text-muted mb-0">Lanjutkan ke checkout, lalu pantau status pesanan lewat halaman Pesanan Saya dan notifikasi.</p>
            </div>
        </div>
    </div>
</section>

{{-- Pembeli --}}
<section id="pembeli" class="pg-section mb-5">
    <div class="pg-label mb-1">Panduan Pembeli</div>
    <h2 class="fw-bold mb-4">Langkah yang paling sering dipakai pembeli</h2>
    <div class="row g-4">
        <div class="col-lg-7">
            <ul class="pg-list">
                <li><i class="fas fa-house"></i>Gunakan <a href="{{ route('home') }}">beranda</a> untuk melihat produk unggulan, kategori, dan banner promo.</li>
                <li><i class="fas fa-store"></i>Buka <a href="{{ route('products.index') }}">katalog produk</a> untuk menelusuri semua produk dan menyaring berdasarkan kategori.</li>
                <li><i class="fas fa-shopping-cart"></i>Masuk ke <a href="{{ route('cart.index') }}">keranjang</a> untuk mengubah jumlah barang atau menghapus item.</li>
                <li><i class="fas fa-table-columns"></i>Buka <a href="{{ route('pembeli.dashboard') }}">dashboard saya</a> untuk ringkasan pesanan, total belanja, dan status terakhir.</li>
                <li><i class="fas fa-receipt"></i>Lihat <a href="{{ route('orders.index') }}">pesanan saya</a> untuk riwayat dan detail status pesanan.</li>
                <li><i class="fas fa-user"></i>Perbarui data diri di <a href="{{ route('pembeli.profil') }}">profil</a> sebelum belanja agar data akun rapi.</li>
                <li><i class="fas fa-bell"></i>Periksa <a href="{{ route('pembeli.notifikasi') }}">notifikasi</a> untuk info perubahan status pesanan.</li>
            </ul>
        </div>
        <div class="col-lg-5">
            <div class="step-card">
                <h5 class="fw-bold mb-3">Alur pembeli yang rapi</h5>
                <div class="d-flex gap-3 mb-3">
                    <div class="step-no flex-shrink-0 mb-0">A</div>
                    <div>
                        <div class="fw-semibold">Cari barang yang diinginkan</div>
                        <div class="text-muted small">Pakai pencarian untuk nama produk atau toko. Bila perlu, saring berdasarkan kategori.</div>
                    </div>
                </div>
                <div class="d-flex gap-3 mb-3">
                    <div class="step-no flex-shrink-0 mb-0">B</div>
                    <div>
                        <div class="fw-semibold">Baca detail produk</div>
                        <div class="text-muted small">Cek stok, harga, dan deskripsi sebelum memutuskan membeli.</div>
                    </div>
                </div>
                <div class="d-flex gap-3">
                    <div class="step-no flex-shrink-0 mb-0">C</div>
                    <div>
                        <div class="fw-semibold">Checkout dan pantau status</div>
                        <div class="text-muted small">Setelah checkout, ikuti instruksi pembayaran lalu cek status di Pesanan Saya dan notifikasi.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Admin --}}
<section id="admin" class="pg-section mb-5">
    <div class="pg-label mb-1">Panduan Admin</div>
    <h2 class="fw-bold mb-4">Kelola produk dan pesanan dari Panel Admin</h2>
    <div class="row g-4">
        <div class="col-lg-7">
            <ul class="pg-list">
                <li><i class="fas fa-gauge"></i><strong>Dashboard admin</strong> menampilkan ringkasan produk, pesanan, dan penjualan.</li>
                <li><i class="fas fa-box"></i><strong>Kelola produk</strong>: tambah, ubah, hapus, serta aktifkan atau nonaktifkan produk yang dijual.</li>
                <li><i class="fas fa-clipboard-list"></i><strong>Kelola pesanan</strong>: lihat daftar pesanan, saring berdasarkan status, dan ubah status pesanan maupun pembayaran.</li>
                <li><i class="fas fa-chart-line"></i><strong>Laporan penjualan</strong> membantu memantau total transaksi dan performa penjualan.</li>
                <li><i class="fas fa-users"></i><strong>Kelola pengguna</strong>: lihat daftar akun dan atur peran pengguna.</li>
            </ul>
            @auth
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-daftar mt-2"><i class="fas fa-gauge me-1"></i> Buka Dashboard Admin</a>
                @endif
            @endauth
        </div>
        <div class="col-lg-5">
            <div class="step-card">
                <h5 class="fw-bold mb-3">Alur kerja admin</h5>
                <ol class="mb-3 ps-3 text-muted">
                    <li class="mb-2">Tambahkan produk dengan foto yang jelas, deskripsi singkat, harga, dan stok yang benar.</li>
                    <li class="mb-2">Pantau pesanan masuk dari halaman pesanan admin.</li>
                    <li class="mb-2">Ubah status pesanan sesuai prosesnya: diproses, dikirim, hingga selesai.</li>
                    <li>Periksa laporan penjualan secara berkala.</li>
                </ol>
                <div class="pg-note small">
                    <i class="fas fa-lightbulb me-1"></i>
                    <strong>Saran penting:</strong> perbarui stok setiap kali ada penjualan agar pembeli tidak checkout barang yang sudah habis.
                </div>
            </div>
        </div>
    </div>
</section>

{{-- FAQ --}}
<section id="faq" class="pg-section mb-4">
    <div class="pg-label mb-1">FAQ</div>
    <h2 class="fw-bold mb-4">Pertanyaan yang sering diajukan</h2>
    <div class="accordion" id="faqAccordion">
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">Apakah saya harus login untuk berbelanja?</button>
            </h2>
            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                <div class="accordion-body text-muted">Anda bisa melihat produk tanpa login, tetapi untuk memakai keranjang, checkout, dan melihat pesanan Anda perlu masuk atau mendaftar terlebih dahulu.</div>
            </div>
        </div>
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">Bagaimana cara melihat status pesanan?</button>
            </h2>
            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body text-muted">Buka menu <strong>Pesanan Saya</strong> atau <strong>Dashboard Saya</strong>. Perubahan status juga muncul di halaman notifikasi.</div>
            </div>
        </div>
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">Bisakah saya membatalkan pesanan?</button>
            </h2>
            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body text-muted">Selama statusnya masih memungkinkan, tombol batalkan tersedia di halaman detail pesanan. Jika tombol tidak muncul, hubungi admin lewat tombol Chat Admin.</div>
            </div>
        </div>
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">Mengapa saya tidak bisa membeli produk tertentu?</button>
            </h2>
            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body text-muted">Pembelian ditolak jika stok habis atau jika Anda adalah pemilik produk tersebut. Pemilik produk tidak dapat membeli produknya sendiri.</div>
            </div>
        </div>
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">Ke mana saya bertanya jika butuh bantuan?</button>
            </h2>
            <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body text-muted">Gunakan tombol <strong>Chat Admin</strong> (WhatsApp) di pojok kanan bawah, atau kirim email ke support@checkoutaja.com.</div>
            </div>
        </div>
    </div>
</section>
@endsection
