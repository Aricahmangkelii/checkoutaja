@extends('layouts.app')

@section('title', 'Detail Pesanan - CheckoutAja')

@section('content')
<div class="mb-3"><a href="{{ route('orders.index') }}" class="text-decoration-none small">&larr; Kembali ke pesanan saya</a></div>

<div class="card p-4 bg-white shadow-sm mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
        <div>
            <h4 class="fw-bold mb-0">{{ $order->invoice_number }}</h4>
            <div class="small text-muted">Dibuat {{ $order->created_at->format('d M Y H:i') }}</div>
        </div>
        <div class="d-flex gap-2">
            <span class="badge {{ $order->statusBadge() }}">{{ $order->status }}</span>
            <span class="badge {{ $order->paymentBadge() }}">{{ $order->payment_status }}</span>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Produk</th><th>Penjual</th><th class="text-end">Harga</th><th class="text-center">Jumlah</th><th class="text-end">Subtotal</th></tr></thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td class="fw-semibold">{{ $item->product->name ?? '(produk dihapus)' }}</td>
                        <td class="small">{{ $item->seller->name ?? '-' }}</td>
                        <td class="text-end">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td class="text-center">{{ $item->quantity }}</td>
                        <td class="text-end">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr><td colspan="4" class="text-end fw-semibold">Total</td><td class="text-end fw-bold text-primary-custom">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td></tr>
            </tfoot>
        </table>
    </div>

    <hr>
    <dl class="row mb-0 small">
        <dt class="col-sm-3">Penerima</dt><dd class="col-sm-9">{{ $order->buyer_name }} &middot; {{ $order->buyer_phone }}</dd>
        <dt class="col-sm-3">Alamat</dt><dd class="col-sm-9">{!! nl2br(e($order->shipping_address)) !!}</dd>
        @if($order->isChatPayment())
            <dt class="col-sm-3">Toko</dt><dd class="col-sm-9">{{ $order->seller?->umkmProfile?->nama_umkm ?? $order->seller?->name ?? '-' }}</dd>
        @endif
        <dt class="col-sm-3">Metode pembayaran</dt><dd class="col-sm-9">{{ $order->payment_method }}</dd>
        <dt class="col-sm-3">Catatan</dt><dd class="col-sm-9">{{ $order->notes ?: '-' }}</dd>
    </dl>

    @if($order->payment_method === 'QRIS' && $order->payment_status === 'Belum Dibayar' && $order->status !== 'Dibatalkan')
        @php $qrisPayload = app(\App\Services\QrisService::class)->dynamicPayload($order->total_amount); @endphp
        <hr>
        <div class="text-center">
            <h5 class="fw-bold mb-1"><i class="fas fa-qrcode text-primary-custom me-2"></i>Bayar dengan QRIS</h5>
            <p class="text-muted small mb-3">Scan kode di bawah memakai aplikasi e-wallet atau mobile banking apa pun yang mendukung QRIS. Nominal terisi otomatis.</p>
            <div class="d-inline-block bg-white p-3 rounded shadow-sm">
                <div id="qrisCode" data-payload="{{ $qrisPayload }}"></div>
            </div>
            <div class="mt-3">
                <div class="small text-muted">Nominal yang harus dibayar</div>
                <div class="fs-4 fw-bold text-primary-custom">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</div>
            </div>
            <div class="alert alert-info small text-start mt-3 mb-0">
                Pastikan nominal di aplikasi Anda sama dengan total di atas. Pesanan akan diproses setelah admin memastikan pembayaran Anda masuk.
            </div>
        </div>
    @endif

    @if($order->isChatPayment() && $order->payment_status === 'Belum Dibayar' && $order->status !== 'Dibatalkan')
        @php $waSeller = $order->whatsappToSeller(); @endphp
        <hr>
        <div class="text-center">
            <h5 class="fw-bold mb-1"><i class="fab fa-whatsapp text-success me-2"></i>Bayar lewat Chat Penjual</h5>
            <p class="text-muted small mb-3">
                Pembayaran pesanan ini dilakukan langsung ke penjual, <strong>bukan ke rekening admin</strong>.
                Chat penjual, tanyakan cara pembayarannya, lalu kirim bukti pembayaran.
            </p>
            <div class="small text-muted">Nominal yang harus dibayar</div>
            <div class="fs-4 fw-bold text-primary-custom mb-3">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</div>
            @if($waSeller)
                <a href="{{ $waSeller }}" target="_blank" rel="noopener" class="btn btn-success fw-semibold px-4 py-2">
                    <i class="fab fa-whatsapp me-1"></i>Chat {{ $order->seller?->umkmProfile?->nama_umkm ?? 'Penjual' }} untuk Bayar
                </a>
            @else
                <div class="alert alert-warning small mb-0">Nomor WhatsApp penjual belum tersedia. Hubungi admin lewat tombol Chat Admin.</div>
            @endif
            <div class="alert alert-info small text-start mt-3 mb-0">
                Pesanan akan diproses setelah penjual memastikan pembayaran Anda diterima.
            </div>
        </div>
    @endif

    @if($order->status === 'Menunggu Pembayaran' && $order->payment_status === 'Belum Dibayar')
        <hr>
        <form action="{{ route('orders.cancel', $order) }}" method="POST" onsubmit="return confirm('Batalkan pesanan ini?')">
            @csrf
            <button type="submit" class="btn btn-outline-danger">Batalkan Pesanan</button>
        </form>
    @endif
</div>
@endsection

@if($order->payment_method === 'QRIS' && $order->payment_status === 'Belum Dibayar' && $order->status !== 'Dibatalkan')
    @push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script>
        (function () {
            var el = document.getElementById('qrisCode');
            if (!el || typeof QRCode === 'undefined') { return; }
            new QRCode(el, {
                text: el.getAttribute('data-payload'),
                width: 280,
                height: 280,
                colorDark: '#000000',
                colorLight: '#ffffff',
                correctLevel: QRCode.CorrectLevel.M
            });
        })();
    </script>
    @endpush
@endif