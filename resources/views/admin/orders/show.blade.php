@extends('layouts.admin')

@section('title', 'Detail Pesanan')
@section('heading', 'Detail Pesanan')

@section('content')
@php
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $locked = $order->isFinal();
@endphp

<div class="mb-3"><a href="{{ route('admin.orders.index') }}" class="text-decoration-none small">&larr; Kembali ke daftar pesanan</a></div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="panel p-3 p-lg-4 mb-3">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                <div>
                    <h2 class="panel-title h5">{{ $order->invoice_number }}</h2>
                    <div class="small text-muted">Dibuat {{ $order->created_at->format('d M Y H:i') }}@if($order->paid_at) &middot; Dibayar {{ $order->paid_at->format('d M Y H:i') }}@endif</div>
                </div>
                <div class="d-flex gap-2">
                    <span class="badge {{ $order->statusBadge() }}">{{ $order->status }}</span>
                    <span class="badge {{ $order->paymentBadge() }}">{{ $order->payment_status }}</span>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Produk</th><th>Penjual</th><th class="text-end">Harga</th><th class="text-center">Jumlah</th><th class="text-end">Subtotal</th></tr></thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td class="fw-semibold">{{ $item->product->name ?? '(produk dihapus)' }}</td>
                                <td class="small">{{ $item->seller->name ?? '-' }}</td>
                                <td class="text-end">{{ $rp($item->price) }}</td>
                                <td class="text-center">{{ $item->quantity }}</td>
                                <td class="text-end">{{ $rp($item->price * $item->quantity) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr><td colspan="4" class="text-end fw-semibold">Total Pembayaran</td><td class="text-end fs-5 fw-bold" style="color: var(--brand);">{{ $rp($order->total_amount) }}</td></tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="panel p-3 p-lg-4">
            <h2 class="panel-title h6 mb-3">Informasi Pembeli &amp; Pengiriman</h2>
            <dl class="row mb-0 small">
                <dt class="col-sm-4">Nama penerima</dt><dd class="col-sm-8">{{ $order->buyer_name }}</dd>
                <dt class="col-sm-4">No. HP / WhatsApp</dt><dd class="col-sm-8">{{ $order->buyer_phone }}</dd>
                <dt class="col-sm-4">Akun pembeli</dt><dd class="col-sm-8">{{ $order->user->name ?? '-' }} ({{ $order->user->email ?? '-' }})</dd>
                <dt class="col-sm-4">Alamat pengiriman</dt><dd class="col-sm-8">{!! nl2br(e($order->shipping_address)) !!}</dd>
                <dt class="col-sm-4">Metode pembayaran</dt><dd class="col-sm-8">{{ $order->payment_method }}</dd>
                <dt class="col-sm-4">Catatan</dt><dd class="col-sm-8">{{ $order->notes ?: '-' }}</dd>
            </dl>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="panel p-3 p-lg-4 mb-3">
            <h2 class="panel-title h6 mb-3">Ubah Status Pesanan</h2>
            @if($locked)
                <div class="alert alert-secondary small mb-0">Pesanan berstatus <strong>{{ $order->status }}</strong> sudah final dan tidak bisa diubah lagi.</div>
            @else
                <form action="{{ route('admin.orders.status', $order) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <select name="status" class="form-select mb-2">
                        @foreach(\App\Models\Order::STATUSES as $st)
                            <option value="{{ $st }}" {{ $order->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-primary w-100" onclick="if (this.form.status.value === 'Dibatalkan') { return confirm('Membatalkan pesanan akan mengembalikan stok produk dan tidak bisa diurungkan. Lanjutkan?'); }">Simpan Status</button>
                </form>
                <div class="form-text mt-2">"Dibatalkan" mengembalikan stok. "Selesai" otomatis menandai pembayaran lunas bila belum.</div>
            @endif
        </div>

        <div class="panel p-3 p-lg-4">
            <h2 class="panel-title h6 mb-3">Status Pembayaran</h2>
            @if($order->status === 'Dibatalkan')
                <div class="alert alert-secondary small mb-0">Pesanan dibatalkan, pembayaran tercatat <strong>{{ $order->payment_status }}</strong>.</div>
            @else
                <form action="{{ route('admin.orders.payment', $order) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <select name="payment_status" class="form-select mb-2">
                        @foreach(\App\Models\Order::PAYMENT_OPTIONS as $ps)
                            <option value="{{ $ps }}" {{ $order->payment_status === $ps ? 'selected' : '' }}>{{ $ps }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-outline-primary w-100">Simpan Pembayaran</button>
                </form>
                <div class="form-text mt-2">Menandai "Dibayar" pada pesanan yang masih menunggu pembayaran akan memindahkannya ke "Diproses".</div>
            @endif
        </div>
    </div>
</div>
@endsection
