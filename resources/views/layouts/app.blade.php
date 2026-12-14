<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CheckoutAja - Belanja Produk UMKM Terverifikasi')</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Font Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #F7F7FA;
            color: #25213A;
        }
        .navbar {
            background-color: #FFFFFF;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(108, 59, 219, 0.05);
            transition: transform 0.2s;
        }
        .card:hover {
            transform: translateY(-3px);
        }

        :root { --brand: #6D28D9; --brand-dark: #5B21B6; --brand-soft: #EDE4FB; }
        .bg-primary-custom { background-color: var(--brand) !important; }
        .btn-primary-custom { background-color: var(--brand); border-color: var(--brand); color: #fff; }
        .btn-primary-custom:hover { background-color: var(--brand-dark); border-color: var(--brand-dark); color: #fff; }
        .text-primary-custom { color: var(--brand) !important; }

        /* Header */
        .site-header { background: linear-gradient(180deg, #E9DDF9 0%, #FFFFFF 100%); position: sticky; top: 0; z-index: 1030; }
        .site-header .brand-logo { font-weight: 800; font-size: 1.35rem; text-decoration: none; letter-spacing: -.5px;
            background: linear-gradient(90deg, #E11D8C 0%, #F59E0B 100%); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .site-header .brand-icon { color: #E11D8C; font-size: 1.6rem; }
        .brand-img { height: 42px; width: auto; max-width: none; display: block; }
        @media (max-width: 767px) { .brand-img { height: 34px; } }
        .search-box { position: relative; }
        .search-box i { position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: #8b8798; }
        .search-box input { padding: .8rem 1rem .8rem 2.6rem; border-radius: 12px; border: 1px solid #E5E1EE; background: rgba(255,255,255,.75); }
        .search-box input:focus { border-color: var(--brand); box-shadow: 0 0 0 .2rem rgba(109,40,217,.15); background:#fff; }
        .link-masuk { color: #25213A; font-weight: 600; text-decoration: none; }
        .link-masuk:hover { color: var(--brand); }
        .btn-daftar { background: var(--brand); color: #fff; font-weight: 600; border-radius: 12px; padding: .65rem 1.4rem; }
        .btn-daftar:hover { background: var(--brand-dark); color: #fff; }

        /* Tombol hamburger & menu samping (mode smartphone) */
        .btn-hamburger { width: 42px; height: 42px; border-radius: 12px; border: 1px solid #E5E1EE; background: #fff; color: #25213A; font-size: 1.15rem; display: inline-flex; align-items: center; justify-content: center; }
        .btn-hamburger:hover { color: var(--brand); border-color: var(--brand); }
        .mobile-menu .offcanvas-header { background: linear-gradient(180deg, #E9DDF9 0%, #FFFFFF 100%); }
        .mobile-menu .menu-link { display: flex; align-items: center; gap: .85rem; padding: .85rem 1.25rem; color: #25213A; font-weight: 500; text-decoration: none; border: 0; background: none; width: 100%; text-align: left; }
        .mobile-menu .menu-link i { width: 22px; text-align: center; color: var(--brand); }
        .mobile-menu .menu-link:hover { background: #F4EFFC; color: var(--brand); }
        .mobile-menu .menu-link.text-danger i { color: #dc3545; }

        /* Bar kategori */
        .cat-wrap { background: #fff; border: 1px solid #E8E5EF; border-radius: 14px; padding: .6rem .75rem; display: flex; align-items: flex-start; gap: .5rem; }
        .cat-list { display: flex; flex-wrap: wrap; gap: .25rem; flex: 1; max-height: 42px; overflow: hidden; transition: max-height .25s ease; }
        .cat-list.expanded { max-height: 400px; }
        .cat-item { white-space: nowrap; padding: .45rem .9rem; border-radius: 10px; color: #4a4560; text-decoration: none; font-size: .92rem; }
        .cat-item:hover { background: #F4EFFC; color: var(--brand); }
        .cat-item.active { background: var(--brand-soft); color: var(--brand); font-weight: 600; }
        .cat-all { width: 34px; height: 34px; border-radius: 10px; background: var(--brand-soft); color: var(--brand); display: flex; align-items: center; justify-content: center; text-decoration: none; flex-shrink: 0; }
        .cat-toggle { width: 34px; height: 34px; border-radius: 10px; border: 1px solid #E5E1EE; background: #fff; color: #4a4560; flex-shrink: 0; }
        .cat-toggle i { transition: transform .2s; }
        .cat-toggle.open i { transform: rotate(180deg); }

        /* Kartu "Mengapa UMKM perlu bergabung" */
        .why-card { background: #fff; border: 1px solid #ECE9F3; border-radius: 18px; padding: 2rem; height: 100%; transition: box-shadow .2s, transform .2s; }
        .why-card:hover { box-shadow: 0 10px 30px rgba(109,40,217,.10); transform: translateY(-3px); }
        .why-icon { width: 56px; height: 56px; border-radius: 14px; background: var(--brand-soft); color: var(--brand); display: flex; align-items: center; justify-content: center; font-size: 1.35rem; margin-bottom: 1.25rem; }

        /* Tombol mengambang Chat Admin */
        .wa-float { position: fixed; right: 24px; bottom: 28px; z-index: 1040; background: #00D95F; color: #fff; font-weight: 600;
            border-radius: 999px; padding: .85rem 1.4rem; text-decoration: none; display: inline-flex; align-items: center; gap: .6rem;
            box-shadow: 0 8px 24px rgba(0,217,95,.35); transition: transform .15s; }
        .wa-float:hover { color: #fff; transform: translateY(-2px); }
        .wa-float i { font-size: 1.4rem; }
        @media (max-width: 575px) { .wa-float span { display: none; } .wa-float { padding: .9rem 1rem; right: 16px; bottom: 20px; } }
        footer {
            background-color: #25213A;
            color: #FFFFFF;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="site-header">
        <div class="container py-3">
            <div class="row align-items-center g-3">
                <div class="col-auto">
                    <a href="{{ route('home') }}" class="d-flex align-items-center text-decoration-none" aria-label="checkoutaja.com">
                        <img src="{{ asset('images/brand-logo.png') }}?v=2" alt="checkoutaja.com" class="brand-img">
                    </a>
                </div>

                <div class="col order-3 order-md-2 col-12 col-md">
                    <form action="{{ route('products.index') }}" method="GET" class="search-box">
                        <i class="fas fa-magnifying-glass"></i>
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                               placeholder="Cari produk, toko, atau kategori...">
                    </form>
                </div>

                <!-- Tombol keranjang + hamburger (smartphone) -->
                <div class="col-auto ms-auto order-2 d-flex d-md-none align-items-center gap-2">
                    @auth
                        <a class="btn-hamburger text-decoration-none" href="{{ route('cart.index') }}" title="Keranjang" aria-label="Keranjang"><i class="fas fa-shopping-cart"></i></a>
                    @endauth
                    <button type="button" class="btn-hamburger" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu" aria-controls="mobileMenu" aria-label="Buka menu">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>

                <!-- Menu biasa (tablet & desktop) -->
                <div class="col-auto ms-auto order-md-3 d-none d-md-flex align-items-center gap-3">
                    @auth
                        <a class="link-masuk" href="{{ route('home') }}">Beranda</a>
                        <a class="link-masuk" href="{{ route('cart.index') }}" title="Keranjang"><i class="fas fa-shopping-cart fs-5"></i></a>
                        <div class="dropdown">
                            <a class="link-masuk dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">{{ auth()->user()->name }}</a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                @if(auth()->user()->role === 'admin')
                                    <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Dashboard Admin</a></li>
                                @else
                                    <li><a class="dropdown-item" href="{{ route('pembeli.dashboard') }}">Dashboard Saya</a></li>
                                @endif
                                <li><a class="dropdown-item" href="{{ route('orders.index') }}">Pesanan Saya</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">Keluar</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a class="link-masuk" href="{{ route('home') }}">Beranda</a>
                        <a class="link-masuk" href="{{ route('login') }}">Masuk</a>
                        <a class="btn btn-daftar" href="{{ route('register') }}">Daftar Sekarang</a>
                    @endauth
                </div>
            </div>

            <!-- Bar kategori -->
            @if(isset($navCategories) && $navCategories->count())
                <div class="cat-wrap mt-3">
                    <a href="{{ route('products.index') }}" class="cat-all" title="Semua kategori"><i class="fas fa-grip"></i></a>
                    <div class="cat-list" id="catList">
                        @foreach($navCategories as $cat)
                            <a href="{{ route('products.index', ['category' => $cat->slug]) }}"
                               class="cat-item {{ request('category') === $cat->slug ? 'active' : '' }}">{{ $cat->name }}</a>
                        @endforeach
                    </div>
                    <button type="button" class="cat-toggle" id="catToggle" aria-label="Tampilkan semua kategori"><i class="fas fa-chevron-down"></i></button>
                </div>
            @endif
        </div>
    </header>

    <!-- Menu samping (hamburger, smartphone) -->
    <div class="offcanvas offcanvas-end mobile-menu d-md-none" tabindex="-1" id="mobileMenu" aria-labelledby="mobileMenuLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title fw-bold" id="mobileMenuLabel">Menu</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
        </div>
        <div class="offcanvas-body p-0">
            @auth
                <div class="px-3 py-3 border-bottom small text-muted">Halo, <span class="fw-semibold text-dark">{{ auth()->user()->name }}</span></div>
            @endauth

            <a class="menu-link" href="{{ route('home') }}"><i class="fas fa-house"></i>Beranda</a>
            <a class="menu-link" href="{{ route('products.index') }}"><i class="fas fa-store"></i>Katalog Produk</a>

            @auth
                <a class="menu-link" href="{{ route('cart.index') }}"><i class="fas fa-shopping-cart"></i>Keranjang</a>
                <a class="menu-link" href="{{ route('orders.index') }}"><i class="fas fa-receipt"></i>Pesanan Saya</a>
                @if(auth()->user()->role === 'admin')
                    <a class="menu-link" href="{{ route('admin.dashboard') }}"><i class="fas fa-gauge"></i>Dashboard Admin</a>
                @else
                    <a class="menu-link" href="{{ route('pembeli.dashboard') }}"><i class="fas fa-table-columns"></i>Dashboard Saya</a>
                @endif
                <hr class="my-2">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="menu-link text-danger"><i class="fas fa-right-from-bracket"></i>Keluar</button>
                </form>
            @else
                <hr class="my-2">
                <a class="menu-link" href="{{ route('login') }}"><i class="fas fa-right-to-bracket"></i>Masuk</a>
                <div class="px-3 pt-2">
                    <a class="btn btn-daftar w-100" href="{{ route('register') }}">Daftar Sekarang</a>
                </div>
            @endauth
        </div>
    </div>

    <!-- Main Content -->
    <main class="py-4">
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="py-5 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <h5 class="fw-bold text-white">checkoutaja.com</h5>
                    <p class="text-white-50">Marketplace modern terpercaya tempat bertemunya penjual dan pembeli dalam satu platform praktis.</p>
                </div>
                <div class="col-md-2 mb-3">
                    <h6 class="text-white fw-bold">Navigasi</h6>
                    <ul class="list-unstyled text-white-50">
                        <li><a href="{{ route('home') }}" class="text-decoration-none text-white-50">Beranda</a></li>
                        <li><a href="{{ route('products.index') }}" class="text-decoration-none text-white-50">Katalog</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-3">
                    <h6 class="text-white fw-bold">Bantuan</h6>
                    <ul class="list-unstyled text-white-50">
                        <li><a href="{{ route('panduan') }}" class="text-decoration-none text-white-50">Panduan Penggunaan</a></li>
                        <li><a href="#" class="text-decoration-none text-white-50">Syarat & Ketentuan</a></li>
                        <li><a href="#" class="text-decoration-none text-white-50">Kebijakan Privasi</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-3">
                    <h6 class="text-white fw-bold">Kontak</h6>
                    <p class="text-white-50 small">Email: support@checkoutaja.com<br>WhatsApp: +{{ config('services.whatsapp.admin') }}</p>
                </div>
            </div>
            <hr class="border-secondary">
            <p class="text-center text-white-50 mb-0">© {{ date('Y') }} checkoutaja.com. All rights reserved.</p>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Chat Admin (WhatsApp) -->
    <a class="wa-float" target="_blank" rel="noopener"
       href="https://wa.me/{{ config('services.whatsapp.admin') }}?text={{ urlencode('Halo Admin CheckoutAja, saya ingin bertanya.') }}">
        <i class="fab fa-whatsapp"></i><span>Chat Admin</span>
    </a>

    <script>
        (function () {
            var btn = document.getElementById('catToggle'), list = document.getElementById('catList');
            if (!btn || !list) return;
            btn.addEventListener('click', function () {
                list.classList.toggle('expanded');
                btn.classList.toggle('open');
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>