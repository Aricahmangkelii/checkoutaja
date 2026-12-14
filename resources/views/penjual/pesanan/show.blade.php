@extends('layouts.pembeli')

@section('title', 'Detail Pesanan Masuk')

@section('content')
<div class="mb-3"><a href="{{ route('penjual.pesanan.index') }}" class="link-brand">&larr; Kembali ke pesanan masuk</a></div>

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

<div class="row g-3">
    <div class="col-lg-7">
        <div class="box mb-3">
            <div class="fw-semibold mb-3">Produk dipesan</div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Produk</th><th class="text-end">Harga</th><th class="text-center">Jumlah</th><th class="text-end">Subtotal</th></tr></thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td class="fw-semibold">{{ $item->product->name ?? '(produk dihapus)' }}</td>
                                <td class="text-end">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td class="text-center">{{ $item->quantity }}</td>
                                <td class="text-end">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr><td colspan="3" class="text-end fw-semibold">Total</td><td class="text-end fw-bold" style="color: var(--brand);">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td></tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="box">
            <div class="fw-semibold mb-3">Data pembeli</div>
            <dl class="row mb-0 small">
                <dt class="col-sm-3">Penerima</dt><dd class="col-sm-9">{{ $order->buyer_name }} &middot; {{ $order->buyer_phone }}</dd>
                <dt class="col-sm-3">Alamat</dt><dd class="col-sm-9">{!! nl2br(e($order->shipping_address)) !!}</dd>
                <dt class="col-sm-3">Catatan</dt><dd class="col-sm-9 mb-0">{{ $order->notes ?: '-' }}</dd>
            </dl>
            @if($wa = $order->whatsappToBuyer())
                <a href="{{ $wa }}" target="_blank" rel="noopener" class="btn btn-success btn-sm fw-semibold mt-3">
                    <i class="fab fa-whatsapp me-1"></i>Chat Pembeli
                </a>
            @endif
        </div>
    </div>

    <div class="col-lg-5">
        <div class="box mb-3">
            <div class="fw-semibold mb-1">Konfirmasi pembayaran</div>
            <div class="small text-muted mb-3">Pembayaran diterima langsung oleh Anda. Tandai <strong>Dibayar</strong> setelah uang masuk, pesanan otomatis menjadi Diproses.</div>
            <form action="{{ route('penjual.pesanan.payment', $order) }}" method="POST" class="d-flex gap-2">
                @csrf
                @method('PATCH')
                <select name="payment_status" class="form-select" @disabled($order->status === 'Dibatalkan')>
                    @foreach(\App\Models\Order::PAYMENT_OPTIONS as $opt)
                        <option value="{{ $opt }}" {{ $order->payment_status === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-brand" @disabled($order->status === 'Dibatalkan')>Simpan</button>
            </form>
        </div>

        <div class="box">
            <div class="fw-semibold mb-1">Status pesanan</div>
            <div class="small text-muted mb-3">Perbarui sesuai proses pengiriman. Pesanan yang dibatalkan mengembalikan stok produk.</div>
            @if($order->isFinal())
                <div class="small text-muted">Pesanan berstatus <strong>{{ $order->status }}</strong> sehingga tidak dapat diubah lagi.</div>
            @else
                <form action="{{ route('penjual.pesanan.status', $order) }}" method="POST" class="d-flex gap-2">
                    @csrf
                    @method('PATCH')
                    <select name="status" class="form-select">
                        @foreach(['Diproses', 'Dikirim', 'Selesai', 'Dibatalkan'] as $opt)
                            <option value="{{ $opt }}" {{ $order->status === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-brand" onclick="if (this.form.status.value === 'Dibatalkan') { return confirm('Batalkan pesanan ini?'); }">Simpan</button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
