@extends('layouts.app')

@section('title', 'Checkout - CheckoutAja')

@section('content')
<h2 class="fw-bold mb-4"><i class="fas fa-credit-card text-primary-custom me-2"></i>Checkout</h2>

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card p-4 bg-white shadow-sm">
            <h5 class="fw-bold mb-3">Data Pengiriman</h5>
            <form action="{{ route('checkout.store') }}" method="POST" id="checkoutForm">
                @csrf
                <div class="mb-3">
                    <label for="buyer_name" class="form-label fw-semibold small">Nama Penerima</label>
                    <input type="text" name="buyer_name" id="buyer_name" value="{{ old('buyer_name', auth()->user()->name) }}"
                           required maxlength="255" class="form-control" placeholder="Contoh: Budi Santoso">
                </div>
                <div class="mb-3">
                    <label for="buyer_phone" class="form-label fw-semibold small">No. HP / WhatsApp</label>
                    <input type="text" name="buyer_phone" id="buyer_phone" value="{{ old('buyer_phone', auth()->user()->phone) }}"
                           required maxlength="20" class="form-control" placeholder="Contoh: 081234567890">
                </div>
                <div class="mb-3">
                    <label for="shipping_address" class="form-label fw-semibold small">Alamat Lengkap Pengiriman</label>
                    <textarea name="shipping_address" id="shipping_address" rows="3" required maxlength="1000" class="form-control"
                              placeholder="Jalan, nomor rumah, RT/RW, kelurahan, kecamatan, kota, kode pos">{{ old('shipping_address', auth()->user()->address) }}</textarea>
                </div>
                @if($umkmNames->isNotEmpty())
                    <div class="alert alert-success small mb-3">
                        <i class="fab fa-whatsapp me-1"></i>
                        Produk dari <strong>{{ $umkmNames->implode(', ') }}</strong> dibayar <strong>langsung ke penjual lewat chat WhatsApp</strong>, bukan ke rekening admin.
                        Setelah pesanan dibuat, tombol chat penjual akan muncul di halaman pesanan.
                        @if($hasPlatformItems || $umkmNames->count() > 1)
                            Pesanan akan dipisah per toko.
                        @endif
                    </div>
                @endif

                @if($hasPlatformItems)
                <div class="mb-3">
                    <label for="payment_method" class="form-label fw-semibold small">Metode Pembayaran</label>
                    <select name="payment_method" id="payment_method" class="form-select" required>
                        @foreach(\App\Models\Order::PAYMENT_METHODS as $method)
                            <option value="{{ $method }}" {{ old('payment_method', \App\Models\Order::PAYMENT_METHODS[0]) === $method ? 'selected' : '' }}>
                                {{ match ($method) { 'Transfer Bank / Simulasi' => 'Transfer Bank (Simulasi)', 'QRIS' => 'QRIS (semua e-wallet & m-banking)', 'COD (Bayar di Tempat)' => 'COD - Bayar di Tempat', default => 'E-Wallet (DANA / OVO / GoPay)' } }}
                            </option>
                        @endforeach
                    </select>
                    <div id="qrisHint" class="small text-muted mt-2 d-none">
                        <i class="fas fa-qrcode me-1"></i>Kode QRIS akan ditampilkan di halaman pesanan setelah Anda menekan tombol Buat Pesanan.
                    </div>
                </div>
                @endif
                <div class="mb-4">
                    <label for="notes" class="form-label fw-semibold small">Catatan untuk Penjual (opsional)</label>
                    <textarea name="notes" id="notes" rows="2" maxlength="500" class="form-control"
                              placeholder="Contoh: tolong dibungkus rapi">{{ old('notes') }}</textarea>
                </div>
                <button type="submit" id="checkoutBtn" class="btn btn-primary-custom w-100 py-2 fw-semibold">
                    <i class="fas fa-check-circle me-1"></i>Buat Pesanan &mdash; Rp {{ number_format($total, 0, ',', '.') }}
                </button>
            </form>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card p-4 bg-white shadow-sm">
            <h5 class="fw-bold mb-3">Ringkasan Pesanan</h5>
            @foreach($items as $item)
                @php $imgUrl = optional($item->product->primaryImage)->image_url; @endphp
                <div class="d-flex align-items-center gap-3 mb-3">
                    @if($imgUrl)
                        <img src="{{ $imgUrl }}" alt="{{ $item->product->name }}" style="width:56px;height:56px;object-fit:cover;border-radius:10px;">
                    @else
                        <div class="d-flex align-items-center justify-content-center flex-shrink-0" style="width:56px;height:56px;border-radius:10px;background:#F4EFFC;color:#6D28D9;"><i class="fas fa-image"></i></div>
                    @endif
                    <div class="flex-grow-1">
                        <div class="fw-semibold">{{ $item->product->name }}</div>
                        <small class="text-muted">{{ $item->quantity }} x Rp {{ number_format($item->product->price, 0, ',', '.') }}</small>
                    </div>
                    <div class="fw-bold">Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</div>
                </div>
            @endforeach
            <hr>
            <div class="d-flex justify-content-between align-items-center">
                <span class="text-muted">Total Bayar</span>
                <span class="fs-5 fw-bold text-primary-custom">Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>
            <div class="small text-muted mt-3">Harga dan stok diperiksa ulang oleh sistem saat pesanan dibuat.</div>
            <a href="{{ route('cart.index') }}" class="small text-decoration-none d-inline-block mt-2">&larr; Kembali ke keranjang</a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Tampilkan petunjuk singkat saat QRIS dipilih.
    (function () {
        var select = document.getElementById('payment_method');
        var hint = document.getElementById('qrisHint');
        if (!select || !hint) { return; }
        function toggle() { hint.classList.toggle('d-none', select.value !== 'QRIS'); }
        select.addEventListener('change', toggle);
        toggle();
    })();

    // Cegah klik ganda: tombol dikunci setelah form dikirim.
    document.getElementById('checkoutForm').addEventListener('submit', function () {
        var btn = document.getElementById('checkoutBtn');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';
    });
</script>
@endpush