@extends('layouts.pembeli')

@section('title', 'Pesanan Masuk')

@push('styles')
<style>
    .page-link { color: var(--brand); } .active > .page-link { background: var(--brand); border-color: var(--brand); color: #fff; }
</style>
@endpush

@section('content')
<h4 class="fw-bold mb-1">Pesanan Masuk</h4>
<div class="small text-muted mb-3">Pembeli membayar langsung ke Anda lewat chat WhatsApp. Tandai pesanan <strong>Dibayar</strong> setelah pembayaran diterima.</div>

<div class="row g-3 mb-3">
    <div class="col-6 col-md-3"><div class="stat" style="border-left-color:#F2B01E;"><div class="lb">Menunggu Pembayaran</div><div class="vl">{{ $statusCounts['Menunggu Pembayaran'] ?? 0 }}</div></div></div>
    <div class="col-6 col-md-3"><div class="stat" style="border-left-color:#2F80ED;"><div class="lb">Diproses</div><div class="vl">{{ $statusCounts['Diproses'] ?? 0 }}</div></div></div>
    <div class="col-6 col-md-3"><div class="stat" style="border-left-color:#A855F7;"><div class="lb">Dikirim</div><div class="vl">{{ $statusCounts['Dikirim'] ?? 0 }}</div></div></div>
    <div class="col-6 col-md-3"><div class="stat" style="border-left-color:#16A34A;"><div class="lb">Selesai</div><div class="vl">{{ $statusCounts['Selesai'] ?? 0 }}</div></div></div>
</div>

<div class="box mb-3">
    <form method="GET" action="{{ route('penjual.pesanan.index') }}" class="row g-2 align-items-end">
        <div class="col-12 col-md-6">
            <label class="form-label small fw-semibold mb-1">Cari pesanan</label>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nomor invoice atau nama pembeli...">
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label small fw-semibold mb-1">Status</label>
            <select name="status" class="form-select">
                <option value="">Semua</option>
                @foreach(\App\Models\Order::STATUSES as $st)
                    <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-md-3 d-flex gap-2">
            <button class="btn btn-brand flex-grow-1" type="submit"><i class="fas fa-magnifying-glass"></i></button>
            <a href="{{ route('penjual.pesanan.index') }}" class="btn btn-outline-secondary" title="Reset"><i class="fas fa-rotate-left"></i></a>
        </div>
    </form>
</div>

<div class="box">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr><th>Invoice</th><th>Pembeli</th><th>Tanggal</th><th class="text-end">Total</th><th>Pembayaran</th><th>Status</th><th></th></tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td class="fw-semibold">{{ $order->invoice_number }}</td>
                        <td class="small">{{ $order->buyer_name }}<br><span class="text-muted">{{ $order->buyer_phone }}</span></td>
                        <td class="small">{{ $order->created_at->format('d M Y') }}</td>
                        <td class="text-end">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        <td><span class="badge {{ $order->paymentBadge() }}">{{ $order->payment_status }}</span></td>
                        <td><span class="badge {{ $order->statusBadge() }}">{{ $order->status }}</span></td>
                        <td class="text-end"><a href="{{ route('penjual.pesanan.show', $order) }}" class="link-brand">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada pesanan masuk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pt-3">{{ $orders->links() }}</div>
</div>
@endsection
