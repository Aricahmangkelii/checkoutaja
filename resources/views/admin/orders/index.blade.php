@extends('layouts.admin')

@section('title', 'Pesanan & Transaksi')
@section('heading', 'Pesanan & Transaksi')

@section('content')
@php $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.'); @endphp

<div class="d-flex flex-wrap gap-2 mb-3">
    <a href="{{ route('admin.orders.index') }}" class="btn btn-sm {{ request()->filled('status') ? 'btn-outline-primary' : 'btn-primary' }}">Semua</a>
    @foreach(\App\Models\Order::STATUSES as $st)
        <a href="{{ route('admin.orders.index', ['status' => $st]) }}" class="btn btn-sm {{ request('status') === $st ? 'btn-primary' : 'btn-outline-primary' }}">
            {{ $st }} <span class="badge bg-light text-dark ms-1">{{ $statusCounts[$st] ?? 0 }}</span>
        </a>
    @endforeach
</div>

<div class="panel mb-3 p-3">
    <form method="GET" action="{{ route('admin.orders.index') }}" class="row g-2 align-items-end">
        <div class="col-12 col-lg-3">
            <label class="form-label small fw-semibold mb-1">Cari (nama pembeli / invoice / email)</label>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Contoh: Budi atau INV-2611...">
        </div>
        <div class="col-6 col-lg-2">
            <label class="form-label small fw-semibold mb-1">Status pesanan</label>
            <select name="status" class="form-select">
                <option value="">Semua</option>
                @foreach(\App\Models\Order::STATUSES as $st)
                    <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-lg-2">
            <label class="form-label small fw-semibold mb-1">Pembayaran</label>
            <select name="payment" class="form-select">
                <option value="">Semua</option>
                @foreach(\App\Models\Order::PAYMENT_STATUSES as $ps)
                    <option value="{{ $ps }}" {{ request('payment') === $ps ? 'selected' : '' }}>{{ $ps }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-lg-2">
            <label class="form-label small fw-semibold mb-1">Dari tanggal</label>
            <input type="date" name="from" value="{{ request('from') }}" class="form-control">
        </div>
        <div class="col-6 col-lg-2">
            <label class="form-label small fw-semibold mb-1">Sampai tanggal</label>
            <input type="date" name="to" value="{{ request('to') }}" class="form-control">
        </div>
        <div class="col-12 col-lg-1 d-flex gap-2">
            <button class="btn btn-primary flex-grow-1" type="submit"><i class="fas fa-magnifying-glass"></i></button>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary" title="Reset"><i class="fas fa-rotate-left"></i></a>
        </div>
    </form>
</div>

<div class="panel">
    <div class="p-3 p-lg-4 pb-2">
        <h2 class="panel-title h6">Daftar Pesanan <span class="text-muted fw-normal">({{ $orders->total() }})</span></h2>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr><th>Invoice</th><th>Pembeli</th><th>Item</th><th>Total</th><th>Pembayaran</th><th>Status</th><th>Tanggal</th><th></th></tr>
            </thead>
            <tbody>
                @forelse($orders as $o)
                    <tr>
                        <td class="fw-semibold">{{ $o->invoice_number }}</td>
                        <td>
                            {{ $o->buyer_name }}
                            <div class="small text-muted">{{ $o->user->email ?? '-' }}</div>
                        </td>
                        <td>{{ $o->items_count }}</td>
                        <td>{{ $rp($o->total_amount) }}</td>
                        <td><span class="badge {{ $o->paymentBadge() }}">{{ $o->payment_status }}</span></td>
                        <td><span class="badge {{ $o->statusBadge() }}">{{ $o->status }}</span></td>
                        <td class="small text-muted">{{ $o->created_at->format('d M Y H:i') }}</td>
                        <td class="text-end"><a href="{{ route('admin.orders.show', $o) }}" class="btn btn-sm btn-outline-primary">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">Tidak ada pesanan yang cocok dengan filter.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-3">{{ $orders->links() }}</div>
</div>
@endsection
