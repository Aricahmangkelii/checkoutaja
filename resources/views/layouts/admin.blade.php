<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Admin') - CheckoutAja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --brand: #6D28D9; --brand-dark: #5B21B6; --brand-deep: #3B0F85; --brand-soft: #EDE4FB;
            --bs-primary: #6D28D9; --bs-primary-rgb: 109, 40, 217; --bs-link-color: #6D28D9; --bs-link-hover-color: #5B21B6;
        }
        body { font-family: 'Poppins', sans-serif; background: #F5F3FA; color: #25213A; }
        .btn-primary { --bs-btn-bg: var(--brand); --bs-btn-border-color: var(--brand); --bs-btn-hover-bg: var(--brand-dark); --bs-btn-hover-border-color: var(--brand-dark); --bs-btn-active-bg: var(--brand-dark); --bs-btn-active-border-color: var(--brand-dark); --bs-btn-disabled-bg: var(--brand); --bs-btn-disabled-border-color: var(--brand); }
        .btn-outline-primary { --bs-btn-color: var(--brand); --bs-btn-border-color: var(--brand); --bs-btn-hover-bg: var(--brand); --bs-btn-hover-border-color: var(--brand); --bs-btn-active-bg: var(--brand); --bs-btn-active-border-color: var(--brand); }
        .form-control:focus, .form-select:focus { border-color: var(--brand); box-shadow: 0 0 0 .2rem rgba(109,40,217,.15); }
        .form-check-input:checked { background-color: var(--brand); border-color: var(--brand); }
        .page-link { color: var(--brand); } .active > .page-link { background: var(--brand); border-color: var(--brand); color: #fff; }

        .sb { position: fixed; inset: 0 auto 0 0; width: 260px; z-index: 1050; display: flex; flex-direction: column; color: #fff; overflow-y: auto;
              background: linear-gradient(180deg, var(--brand-deep) 0%, var(--brand) 100%); transform: translateX(-100%); transition: transform .25s ease; }
        .sb.open { transform: none; }
        .sb-overlay { display: none; position: fixed; inset: 0; background: rgba(20,10,40,.5); z-index: 1040; }
        .sb-overlay.show { display: block; }
        .sb-brand { padding: 1.4rem 1.5rem 1rem; font-weight: 700; font-size: 1.15rem; letter-spacing: -.3px; }
        .sb-brand small { display: block; font-weight: 400; font-size: .72rem; opacity: .7; letter-spacing: .5px; text-transform: uppercase; }
        .sb-nav { padding: .5rem .85rem; flex: 1; }
        .sb-link { display: flex; align-items: center; gap: .75rem; padding: .7rem .9rem; margin-bottom: .2rem; border-radius: 12px; color: rgba(255,255,255,.82); text-decoration: none; font-size: .92rem; transition: background .15s; }
        .sb-link i { width: 20px; text-align: center; }
        .sb-link:hover { background: rgba(255,255,255,.12); color: #fff; }
        .sb-link.active { background: #fff; color: var(--brand); font-weight: 600; }
        .sb-foot { padding: 1rem .85rem 1.25rem; border-top: 1px solid rgba(255,255,255,.14); }

        .topbar { position: sticky; top: 0; z-index: 1030; background: rgba(255,255,255,.92); backdrop-filter: blur(8px); border-bottom: 1px solid #ECE9F3; }
        .burger { border: 0; background: var(--brand-soft); color: var(--brand); width: 40px; height: 40px; border-radius: 10px; }
        .admin-main { min-height: 100vh; }

        .stat-card { background: #fff; border-radius: 16px; padding: 1.15rem 1.25rem; border: 1px solid #ECE9F3; height: 100%; }
        .stat-icon { width: 44px; height: 44px; flex-shrink: 0; border-radius: 12px; display: flex; align-items: center; justify-content: center; background: var(--brand-soft); color: var(--brand); font-size: 1.1rem; }
        .stat-label { color: #7a7690; font-size: .8rem; }
        .stat-value { font-size: 1.5rem; font-weight: 700; line-height: 1.2; }
        .panel { background: #fff; border-radius: 16px; border: 1px solid #ECE9F3; }
        .panel-title { font-weight: 600; margin: 0; }
        .table > :not(caption) > * > * { padding: .8rem .9rem; }
        .table thead th { font-size: .78rem; text-transform: uppercase; letter-spacing: .4px; color: #7a7690; font-weight: 600; background: #FAF9FD; border-bottom: 1px solid #ECE9F3; white-space: nowrap; }
        .thumb { width: 46px; height: 46px; border-radius: 10px; object-fit: cover; background: var(--brand-soft); }

        @media (min-width: 992px) {
            .sb { transform: none; }
            .admin-main { margin-left: 260px; }
            .burger { display: none; }
            .sb-overlay, .sb-overlay.show { display: none; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="sb-overlay" id="sbOverlay"></div>

    <aside class="sb" id="sb">
        <div class="sb-brand">
            <i class="fas fa-bag-shopping me-2"></i>CheckoutAja
            <small>Panel Admin</small>
        </div>
        <nav class="sb-nav">
            <a href="{{ route('admin.dashboard') }}" class="sb-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="fas fa-gauge-high"></i>Dashboard</a>
            <a href="{{ route('admin.products.index') }}" class="sb-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}"><i class="fas fa-box"></i>Produk</a>
            <a href="{{ route('admin.orders.index') }}" class="sb-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}"><i class="fas fa-receipt"></i>Pesanan &amp; Transaksi</a>
            <a href="{{ route('admin.users.index') }}" class="sb-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"><i class="fas fa-users"></i>Pengguna</a>
            <a href="{{ route('admin.umkm.index') }}" class="sb-link {{ request()->routeIs('admin.umkm.*') ? 'active' : '' }}">
                <i class="fas fa-store"></i>Verifikasi UMKM
                @php $umkmMenunggu = \App\Models\UmkmProfile::where('status', 'Menunggu')->count(); @endphp
                @if($umkmMenunggu > 0)
                    <span class="badge bg-warning text-dark ms-auto">{{ $umkmMenunggu }}</span>
                @endif
            </a>
            <a href="{{ route('admin.reports.sales') }}" class="sb-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}"><i class="fas fa-chart-line"></i>Laporan Penjualan</a>
        </nav>
        <div class="sb-foot">
            <a href="{{ route('home') }}" class="sb-link"><i class="fas fa-store"></i>Lihat Situs</a>
            <a href="{{ route('orders.index') }}" class="sb-link"><i class="fas fa-bag-shopping"></i>Pesanan Saya</a>
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="sb-link w-100 border-0 bg-transparent text-start"><i class="fas fa-right-from-bracket"></i>Keluar</button>
            </form>
        </div>
    </aside>

    <div class="admin-main">
        <header class="topbar">
            <div class="d-flex align-items-center gap-3 px-3 px-lg-4 py-3">
                <button type="button" class="burger" id="burger" aria-label="Menu"><i class="fas fa-bars"></i></button>
                <h1 class="h5 fw-bold mb-0 flex-grow-1">@yield('heading', 'Dashboard')</h1>
                <div class="d-flex align-items-center gap-2 small">
                    <span class="d-none d-sm-inline text-muted">{{ auth()->user()->name }}</span>
                    <span class="badge" style="background: var(--brand-soft); color: var(--brand);">Admin</span>
                </div>
            </div>
        </header>

        <main class="p-3 p-lg-4">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            var sb = document.getElementById('sb'), ov = document.getElementById('sbOverlay'), bg = document.getElementById('burger');
            function toggle(open) { sb.classList.toggle('open', open); ov.classList.toggle('show', open); }
            bg.addEventListener('click', function () { toggle(!sb.classList.contains('open')); });
            ov.addEventListener('click', function () { toggle(false); });
        })();
    </script>
    @stack('scripts')
</body>
</html>
