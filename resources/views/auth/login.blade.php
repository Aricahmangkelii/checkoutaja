<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - CheckoutAja.com</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif; min-height: 100vh; margin: 0;
            display: flex; align-items: center; justify-content: center; padding: 2rem 1rem;
            background:
                radial-gradient(circle at 80% 85%, rgba(236, 72, 190, .55) 0%, rgba(236, 72, 190, 0) 45%),
                linear-gradient(135deg, #7B1FD6 0%, #8E1BC9 45%, #B013B0 100%);
        }
        .login-card {
            width: 100%; max-width: 1025px; min-height: 620px; display: flex; overflow: hidden;
            border-radius: 28px; border: 1px solid rgba(255,255,255,.35);
            box-shadow: 0 30px 70px rgba(40, 0, 80, .35);
        }
        /* ---- kiri ---- */
        .login-left {
            flex: 1 1 50%; color: #fff; padding: 3rem 2.6rem; display: flex; flex-direction: column; justify-content: center;
            background:
                radial-gradient(circle at 20% 10%, rgba(255,255,255,.14) 0%, rgba(255,255,255,0) 40%),
                radial-gradient(circle at 70% 100%, rgba(236,72,190,.5) 0%, rgba(236,72,190,0) 55%),
                linear-gradient(160deg, #7B1FD6 0%, #8E1BC9 60%, #B013B0 100%);
        }
        .login-pill { align-self: flex-start; background: rgba(255,255,255,.16); border: 1px solid rgba(255,255,255,.35);
            border-radius: 999px; padding: .4rem 1rem; font-size: .85rem; font-weight: 600; margin-bottom: 1.4rem; }
        .login-left h1 { font-weight: 800; font-size: clamp(1.7rem, 3.2vw, 2.15rem); line-height: 1.2; margin-bottom: 1rem; }
        .login-left p.lead-kecil { font-size: .9rem; line-height: 1.65; color: rgba(255,255,255,.92); margin-bottom: 1.8rem; max-width: 420px; }
        .login-poin { display: flex; gap: .8rem; align-items: flex-start; margin-bottom: .9rem; font-size: .9rem; line-height: 1.5; }
        .login-poin .no { flex-shrink: 0; min-width: 28px; height: 22px; padding: 0 .5rem; border-radius: 999px; background: rgba(255,255,255,.22);
            font-size: .7rem; font-weight: 600; display: inline-flex; align-items: center; justify-content: center; margin-top: 2px; }
        /* ---- kanan ---- */
        .login-right { flex: 1 1 50%; background: #FBF7FF; padding: 2.4rem 2.2rem; display: flex; flex-direction: column; justify-content: center; }
        .login-label-kecil { color: #9333EA; font-weight: 700; font-size: .8rem; letter-spacing: .12em; margin-bottom: .35rem; }
        .login-right h2 { font-weight: 700; font-size: 1.7rem; color: #1E1B2E; margin-bottom: .35rem; }
        .login-right .sub { font-size: .82rem; color: #5F5A73; margin-bottom: 1.3rem; }
        .login-right label.f { font-size: .82rem; font-weight: 600; color: #1E1B2E; margin-bottom: .35rem; display: block; }
        .login-right .inp { width: 100%; border: 1px solid #E3DCEE; background: #fff; border-radius: 14px; padding: .8rem 1rem; font-size: .85rem; outline: none; transition: border .15s, box-shadow .15s; }
        .login-right .inp:focus { border-color: #9333EA; box-shadow: 0 0 0 .2rem rgba(147,51,234,.15); }
        .login-right .inp.salah { border-color: #DC3545; }
        .pesan-salah { color: #DC3545; font-size: .75rem; margin-top: .3rem; }
        .baris-opsi { display: flex; justify-content: space-between; align-items: center; font-size: .82rem; color: #4B465E; }
        .baris-opsi label { display: flex; align-items: center; gap: .5rem; margin: 0; cursor: pointer; }
        .baris-opsi input[type=checkbox] { width: 16px; height: 16px; accent-color: #7C22D6; }
        .baris-opsi a { color: #9333EA; font-weight: 600; text-decoration: none; }
        .baris-opsi a:hover { text-decoration: underline; }
        .btn-masuk-utama { width: 100%; border: 0; color: #fff; font-weight: 700; padding: .9rem; border-radius: 12px; font-size: .95rem;
            background: linear-gradient(90deg, #A22BE0 0%, #6D28D9 100%); box-shadow: 0 10px 22px rgba(124,34,214,.3); transition: transform .15s; }
        .btn-masuk-utama:hover { transform: translateY(-2px); }
        .pemisah { position: relative; text-align: center; margin: 1.2rem 0; }
        .pemisah::before { content: ""; position: absolute; left: 0; right: 0; top: 50%; border-top: 1px solid #E3DCEE; }
        .pemisah span { position: relative; background: #FBF7FF; padding: 0 .7rem; font-size: .75rem; color: #6B6680; }
        .btn-google { width: 100%; display: flex; align-items: center; justify-content: center; gap: .7rem; background: #fff; border: 1px solid #E3DCEE;
            border-radius: 12px; padding: .8rem; font-weight: 600; font-size: .9rem; color: #2B2740; text-decoration: none; transition: box-shadow .15s; }
        .btn-google:hover { box-shadow: 0 6px 16px rgba(60,40,100,.12); color: #2B2740; }
        .belum-punya { text-align: center; font-size: .82rem; color: #5F5A73; margin: 1.1rem 0 0; }
        .belum-punya a { color: #9333EA; font-weight: 700; text-decoration: none; }
        @media (max-width: 767px) {
            .login-card { flex-direction: column; min-height: 0; }
            .login-left { padding: 2rem 1.5rem; }
            .login-right { padding: 1.8rem 1.4rem; }
        }
    </style>
</head>
<body>
<div class="login-card">

    {{-- ===== KIRI ===== --}}
    <div class="login-left">
        <span class="login-pill">🛒 CheckoutAja.com</span>
        <h1>Login hari ini, order baru bisa masuk hari ini juga.</h1>
        <p class="lead-kecil">Satu dashboard buat kelola produk, cek pembayaran otomatis, dan pantau pesanan tanpa ribet pindah-pindah aplikasi.</p>

        <div class="login-poin"><span class="no">01</span><span>Upload produk cepat, stok dan harga langsung sinkron.</span></div>
        <div class="login-poin"><span class="no">02</span><span>Pembayaran tercatat otomatis, lebih mudah rekap omzet harian.</span></div>
        <div class="login-poin"><span class="no">03</span><span>Dukungan UMKM Indonesia dengan alur yang sederhana.</span></div>
    </div>

    {{-- ===== KANAN ===== --}}
    <div class="login-right">
        <div class="login-label-kecil">MASUK</div>
        <h2>Lanjutkan ke dashboard Anda</h2>
        <p class="sub">Masukkan akun yang biasa Anda pakai di CheckoutAja.</p>

        @if(session('error'))
            <div class="alert alert-danger py-2 small">{{ session('error') }}</div>
        @endif
        @if(session('success') || session('status'))
            <div class="alert alert-success py-2 small">{{ session('success') ?? session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}" novalidate>
            @csrf
            <div class="mb-3">
                <label class="f" for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" class="inp @error('email') salah @enderror"
                       placeholder="nama@email.com" autocomplete="email" required autofocus>
                @error('email') <div class="pesan-salah">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="f" for="password">Password</label>
                <input id="password" type="password" name="password" class="inp @error('password') salah @enderror"
                       placeholder="Masukkan password Anda" autocomplete="current-password" required>
                @error('password') <div class="pesan-salah">{{ $message }}</div> @enderror
            </div>

            <div class="baris-opsi mb-3">
                <label for="remember">
                    <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    Ingat saya
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}">Lupa password?</a>
                @endif
            </div>

            <button type="submit" class="btn-masuk-utama">Masuk</button>
        </form>

        <div class="pemisah"><span>atau lanjutkan dengan</span></div>

        <a href="{{ route('auth.google') }}" class="btn-google">
            <svg width="20" height="20" viewBox="0 0 48 48" aria-hidden="true">
                <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
                <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
                <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
            </svg>
            Masuk dengan Google
        </a>

        <p class="belum-punya">Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a></p>
    </div>
</div>
</body>
</html>