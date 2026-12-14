<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - CheckoutAja.com</title>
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
        .reg-card {
            width: 100%; max-width: 1025px; display: flex; overflow: hidden;
            border-radius: 28px; border: 1px solid rgba(255,255,255,.35);
            box-shadow: 0 30px 70px rgba(40, 0, 80, .35);
        }
        /* ---- kiri ---- */
        .reg-left {
            flex: 1 1 50%; color: #fff; padding: 3rem 2.6rem; display: flex; flex-direction: column; justify-content: center;
            background:
                radial-gradient(circle at 20% 10%, rgba(255,255,255,.14) 0%, rgba(255,255,255,0) 40%),
                radial-gradient(circle at 70% 100%, rgba(236,72,190,.5) 0%, rgba(236,72,190,0) 55%),
                linear-gradient(160deg, #7B1FD6 0%, #8E1BC9 60%, #B013B0 100%);
        }
        .reg-pill { align-self: flex-start; background: rgba(255,255,255,.16); border: 1px solid rgba(255,255,255,.35);
            border-radius: 999px; padding: .4rem 1rem; font-size: .85rem; font-weight: 600; margin-bottom: 1.4rem; }
        .reg-left h1 { font-weight: 800; font-size: clamp(1.7rem, 3.2vw, 2.15rem); line-height: 1.2; margin-bottom: 1rem; }
        .reg-left p.lead-kecil { font-size: .9rem; line-height: 1.65; color: rgba(255,255,255,.92); margin-bottom: 1.8rem; max-width: 420px; }
        .reg-poin { display: flex; gap: .8rem; align-items: flex-start; margin-bottom: .9rem; font-size: .9rem; line-height: 1.5; }
        .reg-poin .no { flex-shrink: 0; min-width: 28px; height: 22px; padding: 0 .5rem; border-radius: 999px; background: rgba(255,255,255,.22);
            font-size: .7rem; font-weight: 600; display: inline-flex; align-items: center; justify-content: center; margin-top: 2px; }
        /* ---- kanan ---- */
        .reg-right { flex: 1 1 50%; background: #FBF7FF; padding: 2.4rem 2.2rem; }
        .reg-label-kecil { color: #9333EA; font-weight: 700; font-size: .8rem; letter-spacing: .12em; margin-bottom: .35rem; }
        .reg-right h2 { font-weight: 700; font-size: 1.7rem; color: #1E1B2E; margin-bottom: .35rem; }
        .reg-right .sub { font-size: .82rem; color: #5F5A73; margin-bottom: 1.3rem; }
        .reg-right label.f { font-size: .82rem; font-weight: 600; color: #1E1B2E; margin-bottom: .35rem; display: block; }
        .reg-right .inp { width: 100%; border: 1px solid #E3DCEE; background: #fff; border-radius: 14px; padding: .8rem 1rem; font-size: .85rem; outline: none; transition: border .15s, box-shadow .15s; }
        .reg-right .inp:focus { border-color: #9333EA; box-shadow: 0 0 0 .2rem rgba(147,51,234,.15); }
        .reg-right .inp.salah { border-color: #DC3545; }
        .pesan-salah { color: #DC3545; font-size: .75rem; margin-top: .3rem; }
        .terms-box { background: #F4EDFB; border-radius: 12px; padding: .75rem 1rem; display: flex; gap: .7rem; align-items: center; font-size: .78rem; color: #4B465E; }
        .terms-box input { width: 17px; height: 17px; accent-color: #7C22D6; flex-shrink: 0; }
        .btn-daftar-utama { width: 100%; border: 0; color: #fff; font-weight: 700; padding: .9rem; border-radius: 12px; font-size: .95rem;
            background: linear-gradient(90deg, #A22BE0 0%, #6D28D9 100%); box-shadow: 0 10px 22px rgba(124,34,214,.3); transition: transform .15s; }
        .btn-daftar-utama:hover { transform: translateY(-2px); }
        .pemisah { position: relative; text-align: center; margin: 1.2rem 0; }
        .pemisah::before { content: ""; position: absolute; left: 0; right: 0; top: 50%; border-top: 1px solid #E3DCEE; }
        .pemisah span { position: relative; background: #FBF7FF; padding: 0 .7rem; font-size: .75rem; color: #6B6680; }
        .btn-google { width: 100%; display: flex; align-items: center; justify-content: center; gap: .7rem; background: #fff; border: 1px solid #E3DCEE;
            border-radius: 12px; padding: .8rem; font-weight: 600; font-size: .9rem; color: #2B2740; text-decoration: none; transition: box-shadow .15s; }
        .btn-google:hover { box-shadow: 0 6px 16px rgba(60,40,100,.12); color: #2B2740; }
        .sudah-punya { text-align: center; font-size: .82rem; color: #5F5A73; margin: 1.1rem 0 0; }
        .sudah-punya a { color: #9333EA; font-weight: 700; text-decoration: none; }
        @media (max-width: 767px) {
            .reg-card { flex-direction: column; }
            .reg-left { padding: 2rem 1.5rem; }
            .reg-right { padding: 1.8rem 1.4rem; }
        }
    </style>
</head>
<body>
<div class="reg-card">

    {{-- ===== KIRI ===== --}}
    <div class="reg-left">
        <span class="reg-pill">🚀 CheckoutAja.com</span>
        <h1>Buka toko digital yang siap dipakai dari hari pertama.</h1>
        <p class="lead-kecil">Cocok untuk UMKM yang mau jualan lebih rapi: produk tertata, pembayaran otomatis, dan notifikasi pesanan real-time.</p>

        <div class="reg-poin"><span class="no">01</span><span>Etalase online langsung aktif tanpa setup teknis rumit.</span></div>
        <div class="reg-poin"><span class="no">02</span><span>Pembayaran dan status pesanan tercatat otomatis.</span></div>
        <div class="reg-poin"><span class="no">03</span><span>Dibangun untuk kebutuhan UMKM Indonesia, bukan template generik.</span></div>
    </div>

    {{-- ===== KANAN ===== --}}
    <div class="reg-right">
        <div class="reg-label-kecil">DAFTAR</div>
        <h2>Buat akun CheckoutAja</h2>
        <p class="sub">Isi email, nomor, dan password. Alamat nanti bisa dilengkapi di halaman profil.</p>

        @if(session('error'))
            <div class="alert alert-danger py-2 small">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('register') }}" novalidate>
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="f" for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" class="inp @error('email') salah @enderror"
                           placeholder="nama@email.com" autocomplete="email" required autofocus>
                    @error('email') <div class="pesan-salah">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="f" for="phone">Nomor WhatsApp</label>
                    <input id="phone" type="text" name="phone" value="{{ old('phone') }}" class="inp @error('phone') salah @enderror"
                           placeholder="08xxxxxxxxxx atau 62xxxxxxxxxx" autocomplete="tel" required>
                    @error('phone') <div class="pesan-salah">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="f" for="password">Password</label>
                    <input id="password" type="password" name="password" class="inp @error('password') salah @enderror"
                           placeholder="Minimal 8 karakter" autocomplete="new-password" required>
                    @error('password') <div class="pesan-salah">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="f" for="password_confirmation">Konfirmasi password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" class="inp"
                           placeholder="Ulangi password" autocomplete="new-password" required>
                </div>
            </div>

            <label class="terms-box mt-3 mb-3" for="terms">
                <input type="checkbox" id="terms" name="terms" value="1" {{ old('terms') ? 'checked' : '' }}>
                <span>Saya setuju dengan syarat penggunaan dan kebijakan privasi CheckoutAja.</span>
            </label>
            @error('terms') <div class="pesan-salah mb-2">{{ $message }}</div> @enderror

            <button type="submit" class="btn-daftar-utama">Daftar</button>
        </form>

        <div class="pemisah"><span>atau daftar dengan</span></div>

        <a href="{{ route('auth.google') }}" class="btn-google">
            <svg width="20" height="20" viewBox="0 0 48 48" aria-hidden="true">
                <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
                <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
                <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
            </svg>
            Daftar dengan Google
        </a>

        <p class="sudah-punya">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
    </div>
</div>
</body>
</html>