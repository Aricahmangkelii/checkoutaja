<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - CheckoutAja</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --brand: #7C22D6; --brand-dark: #5B21B6; --brand-soft: #F4EFFC; }
        body { font-family: 'Poppins', sans-serif; background: #F7F7FA; color: #1E1B2E; }
        .form-control:focus { border-color: var(--brand); box-shadow: 0 0 0 .2rem rgba(124,34,214,.15); }
        .btn-brand { background: var(--brand); border-color: var(--brand); color: #fff; font-weight: 600; }
        .btn-brand:hover { background: var(--brand-dark); border-color: var(--brand-dark); color: #fff; }

        /* ===== Sidebar ===== */
        .ps { position: fixed; inset: 0 auto 0 0; width: 250px; z-index: 1050; display: flex; flex-direction: column; background: #fff;
              border-right: 1px solid #ECE9F3; overflow-y: auto; transform: translateX(-100%); transition: transform .25s ease; }
        .ps.open { transform: none; }
        .ps-overlay { display: none; position: fixed; inset: 0; background: rgba(20,10,40,.5); z-index: 1040; }
        .ps-overlay.show { display: block; }
        .ps-head { display: flex; align-items: center; gap: .75rem; padding: 1.15rem 1.25rem; color: #fff;
                   background: linear-gradient(135deg, #7C22D6 0%, #A21CAF 100%); text-decoration: none; }
        .ps-logo { width: 34px; height: 34px; border-radius: 10px; background: rgba(255,255,255,.2); display: flex; align-items: center; justify-content: center; }
        .ps-head b { display: block; font-size: 1.05rem; line-height: 1.1; }
        .ps-head small { font-size: .68rem; opacity: .85; }
        .ps-user { display: flex; align-items: center; gap: .7rem; padding: .9rem 1.25rem; border-bottom: 1px solid #ECE9F3; }
        .ps-avatar { width: 40px; height: 40px; flex-shrink: 0; border-radius: 50%; background: var(--brand); color: #fff; font-weight: 700; display: flex; align-items: center; justify-content: center; }
        .ps-user .nm { font-weight: 600; font-size: .85rem; line-height: 1.2; }
        .ps-user .em { font-size: .68rem; color: #7a7690; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 150px; }
        .ps-label { padding: 1rem 1.25rem .35rem; font-size: .66rem; font-weight: 600; letter-spacing: .08em; color: #8b8798; text-transform: uppercase; }
        .ps-link { display: flex; align-items: center; gap: .8rem; padding: .62rem 1.25rem; color: #25213A; text-decoration: none; font-size: .88rem; border-left: 3px solid transparent; }
        .ps-link i { width: 18px; text-align: center; color: #5b5675; }
        .ps-link:hover { background: var(--brand-soft); color: var(--brand); }
        .ps-link.active { background: var(--brand-soft); color: var(--brand); font-weight: 600; border-left-color: var(--brand); }
        .ps-link.active i { color: var(--brand); }
        .ps-badge { margin-left: auto; background: var(--brand); color: #fff; border-radius: 999px; font-size: .68rem; padding: .1rem .5rem; }
        .ps-foot { margin-top: auto; padding: 1.25rem; }
        .btn-logout { width: 100%; display: flex; align-items: center; justify-content: center; gap: .5rem; padding: .6rem; border-radius: 10px;
                      background: #FFF5F5; color: #DC3545; border: 1px solid #F5B5BB; font-weight: 600; font-size: .88rem; }
        .btn-logout:hover { background: #FDE8EA; }

        /* ===== Konten ===== */
        .pm { min-height: 100vh; }
        .pm-top { position: sticky; top: 0; z-index: 1030; background: #fff; border-bottom: 1px solid #ECE9F3; }
        .burger { border: 0; background: var(--brand-soft); color: var(--brand); width: 40px; height: 40px; border-radius: 10px; }
        .pm-body { padding: 1.5rem 1rem 3rem; max-width: 1120px; margin: 0 auto; }
        @media (min-width: 992px) {
            .ps { transform: none; }
            .pm { margin-left: 250px; }
            .pm-top, .ps-overlay, .ps-overlay.show { display: none; }
            .pm-body { padding: 1.75rem 2rem 3rem; }
        }

        .banner-jual { display: flex; align-items: center; gap: 1rem; flex-wrap: wrap; background: #07A557; color: #fff; border-radius: 14px; padding: 1.1rem 1.4rem; }
        .banner-jual .ic { width: 52px; height: 52px; border-radius: 50%; background: rgba(255,255,255,.2); display: flex; align-items: center; justify-content: center; font-size: 1.35rem; flex-shrink: 0; }
        .banner-jual .tt { font-weight: 700; font-size: 1rem; }
        .banner-jual .st { font-size: .78rem; opacity: .95; }
        .banner-jual .btn { background: #fff; color: #1E1B2E; font-weight: 600; border-radius: 8px; padding: .55rem 1.3rem; }
        .card-total { background: #A02AE8; color: #fff; border-radius: 16px; padding: 1.5rem 1.75rem; display: flex; justify-content: space-between; align-items: center; gap: 1rem; }
        .card-total .lb { font-size: .8rem; font-weight: 600; }
        .card-total .vl { font-size: 2.2rem; font-weight: 700; line-height: 1.2; }
        .card-total .sb { font-size: .72rem; opacity: .9; }
        .card-total .ic { width: 64px; height: 50px; border-radius: 10px; background: rgba(0,0,0,.14); display: flex; align-items: center; justify-content: center; font-size: 1.6rem; color: rgba(255,255,255,.55); }
        .stat { background: #fff; border-radius: 12px; box-shadow: 0 2px 8px rgba(30,27,46,.06); padding: 1rem 1.1rem; border-left: 4px solid; height: 100%; }
        .stat .em { font-size: 1.5rem; line-height: 1; }
        .stat .lb { font-size: .72rem; color: #4b465e; margin-top: .6rem; }
        .stat .vl { font-size: 1.35rem; font-weight: 700; }
        .box { background: #fff; border-radius: 12px; box-shadow: 0 2px 8px rgba(30,27,46,.06); padding: 1.1rem 1.25rem; }
        .box-cart { border-left: 4px solid #A855F7; }
        .mini { background: #FAF5FF; border-radius: 10px; padding: .75rem 1rem; height: 100%; }
        .mini .lb { font-size: .72rem; color: #4b465e; }
        .mini .vl { font-size: 1.15rem; font-weight: 700; }
        .link-brand { color: var(--brand); font-weight: 600; text-decoration: none; font-size: .8rem; }
        .link-brand:hover { text-decoration: underline; }
        .table thead th { font-size: .72rem; text-transform: uppercase; letter-spacing: .4px; color: #7a7690; font-weight: 600; background: #FAF9FD; white-space: nowrap; }
    </style>
    @stack('styles')
</head>
<body>
    <div class="ps-overlay" id="psOverlay"></div>

    <aside class="ps" id="ps">
        <a href="{{ route('pembeli.dashboard') }}" class="ps-head">
            <span class="ps-logo"><i class="fas fa-mobile-screen-button"></i></span>
            <span><b>CheckoutAja</b><small>User Panel</small></span>
        </a>

        <div class="ps-user">
            <div class="ps-avatar">{{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</div>
            <div>
                <div class="nm">{{ \Illuminate\Support\Str::limit(auth()->user()->name, 18) }}</div>
                <div class="em">{{ auth()->user()->email }}</div>
            </div>
        </div>

        <div class="ps-label">Menu Utama</div>
        <a href="{{ route('pembeli.dashboard') }}" class="ps-link {{ request()->routeIs('pembeli.dashboard') ? 'active' : '' }}"><i class="fas fa-house"></i>Dashboard</a>

        <div class="ps-label">Aktivitas</div>
        <a href="{{ route('home') }}" class="ps-link"><i class="fas fa-cart-shopping"></i>Belanja</a>
        <a href="{{ route('orders.index') }}" class="ps-link"><i class="fas fa-bag-shopping"></i>Pesanan Saya</a>
        <a href="{{ route('cart.index') }}" class="ps-link"><i class="fas fa-basket-shopping"></i>Keranjang</a>

        <div class="ps-label">Penjual</div>
        @if(auth()->user()->isApprovedSeller())
            <a href="{{ route('penjual.produk.index') }}" class="ps-link {{ request()->routeIs('penjual.produk.*') ? 'active' : '' }}"><i class="fas fa-box"></i>Produk Saya</a>
            @php $pesananAktif = \App\Models\Order::where('seller_id', auth()->id())->whereIn('status', ['Menunggu Pembayaran', 'Menunggu Konfirmasi', 'Diproses'])->count(); @endphp
            <a href="{{ route('penjual.pesanan.index') }}" class="ps-link {{ request()->routeIs('penjual.pesanan.*') ? 'active' : '' }}"><i class="fas fa-clipboard-list"></i>Pesanan Masuk @if($pesananAktif > 0)<span class="ps-badge">{{ $pesananAktif }}</span>@endif</a>
        @endif
        <a href="{{ route('umkm.create') }}" class="ps-link {{ request()->routeIs('umkm.*') ? 'active' : '' }}"><i class="fas fa-store"></i>{{ auth()->user()->umkmProfile ? 'Data UMKM' : 'Daftar Jadi Penjual' }}</a>

        <div class="ps-label">Akun</div>
        <a href="{{ route('pembeli.notifikasi') }}" class="ps-link {{ request()->routeIs('pembeli.notifikasi') ? 'active' : '' }}"><i class="far fa-bell"></i>Notifikasi</a>
        <a href="{{ route('pembeli.profil') }}" class="ps-link {{ request()->routeIs('pembeli.profil*') ? 'active' : '' }}"><i class="far fa-user"></i>Profil Saya</a>

        <div class="ps-foot">
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn-logout"><i class="fas fa-right-from-bracket"></i>Logout</button>
            </form>
        </div>
    </aside>

    <div class="pm">
        <header class="pm-top">
            <div class="d-flex align-items-center gap-3 px-3 py-2">
                <button type="button" class="burger" id="psBurger" aria-label="Menu"><i class="fas fa-bars"></i></button>
                <a href="{{ route('home') }}" class="text-decoration-none fw-bold" style="color: var(--brand);">CheckoutAja</a>
                <a href="{{ route('home') }}" class="ms-auto small text-decoration-none text-muted"><i class="fas fa-store me-1"></i>Lihat Situs</a>
            </div>
        </header>

        <main class="pm-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            var ps = document.getElementById('ps'), ov = document.getElementById('psOverlay'), bg = document.getElementById('psBurger');
            function toggle(open) { ps.classList.toggle('open', open); ov.classList.toggle('show', open); }
            bg.addEventListener('click', function () { toggle(!ps.classList.contains('open')); });
            ov.addEventListener('click', function () { toggle(false); });
        })();
    </script>
    @stack('scripts')
</body>
</html>