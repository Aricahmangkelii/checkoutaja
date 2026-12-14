@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
@php $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.'); @endphp

<div class="row g-3 mb-3">
    <div class="col-6 col-xl-3">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon"><i class="fas fa-box"></i></div>
            <div>
                <div class="stat-label">Total Produk</div>
                <div class="stat-value">{{ number_format($stats['products']) }}</div>
                <div class="stat-label">{{ $stats['active_products'] }} aktif</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon"><i class="fas fa-receipt"></i></div>
            <div>
                <div class="stat-label">Total Pesanan</div>
                <div class="stat-value">{{ number_format($stats['orders']) }}</div>
                <div class="stat-label">{{ $stats['paid_orders'] }} sudah dibayar</div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-xl-3">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon"><i class="fas fa-wallet"></i></div>
            <div>
                <div class="stat-label">Total Transaksi</div>
                <div class="stat-value">{{ $rp($stats['transactions']) }}</div>
                <div class="stat-label">Bulan ini {{ $rp($stats['month_revenue']) }}</div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-xl-3">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon"><i class="fas fa-users"></i></div>
            <div>
                <div class="stat-label">Total Pengguna</div>
                <div class="stat-value">{{ number_format($stats['users']) }}</div>
                <a href="{{ route('admin.users.index') }}" class="stat-label text-decoration-none">Kelola pengguna</a>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-12 col-md-4">
        <a href="{{ route('admin.orders.index', ['status' => 'Menunggu Pembayaran']) }}" class="text-decoration-none text-reset">
            <div class="stat-card d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#FEF3C7;color:#B45309;"><i class="fas fa-hourglass-half"></i></div>
                <div><div class="stat-label">Menunggu Pembayaran</div><div class="stat-value">{{ $stats['pending'] }}</div></div>
            </div>
        </a>
    </div>
    <div class="col-12 col-md-4">
        <a href="{{ route('admin.orders.index', ['status' => 'Diproses']) }}" class="text-decoration-none text-reset">
            <div class="stat-card d-flex align-items-center gap-3">
                <div class="stat-icon"><i class="fas fa-gears"></i></div>
                <div><div class="stat-label">Pesanan Diproses</div><div class="stat-value">{{ $stats['processing'] }}</div></div>
            </div>
        </a>
    </div>
    <div class="col-12 col-md-4">
        <a href="{{ route('admin.orders.index', ['status' => 'Selesai']) }}" class="text-decoration-none text-reset">
            <div class="stat-card d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#DCFCE7;color:#15803D;"><i class="fas fa-circle-check"></i></div>
                <div><div class="stat-label">Pesanan Selesai</div><div class="stat-value">{{ $stats['completed'] }}</div></div>
            </div>
        </a>
    </div>
</div>

<div class="panel p-3 p-lg-4 mb-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h2 class="panel-title h6">Statistik Penjualan</h2>
            <div class="stat-label">14 hari terakhir &middot; hanya pesanan yang sudah dibayar dan tidak dibatalkan</div>
        </div>
        <a href="{{ route('admin.reports.sales') }}" class="btn btn-outline-primary btn-sm">Laporan lengkap</a>
    </div>
    <div style="position: relative; height: 280px;"><canvas id="salesChart"></canvas></div>
</div>

<div class="panel">
    <div class="d-flex justify-content-between align-items-center p-3 p-lg-4 pb-2">
        <h2 class="panel-title h6">Transaksi Terbaru</h2>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-primary btn-sm">Semua pesanan</a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr><th>Invoice</th><th>Pembeli</th><th>Total</th><th>Pembayaran</th><th>Status</th><th>Tanggal</th><th></th></tr>
            </thead>
            <tbody>
                @forelse($recentOrders as $o)
                    <tr>
                        <td class="fw-semibold">{{ $o->invoice_number }}</td>
                        <td>{{ $o->buyer_name }}</td>
                        <td>{{ $rp($o->total_amount) }}</td>
                        <td><span class="badge {{ $o->paymentBadge() }}">{{ $o->payment_status }}</span></td>
                        <td><span class="badge {{ $o->statusBadge() }}">{{ $o->status }}</span></td>
                        <td class="text-muted small">{{ $o->created_at->format('d M Y H:i') }}</td>
                        <td class="text-end"><a href="{{ route('admin.orders.show', $o) }}" class="btn btn-sm btn-outline-primary">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    (function () {
        var el = document.getElementById('salesChart');
        if (!el || typeof Chart === 'undefined') return;
        new Chart(el, {
            type: 'bar',
            data: {
                labels: @json($chartLabels),
                datasets: [{
                    label: 'Penjualan (Rp)',
                    data: @json($chartValues),
                    backgroundColor: 'rgba(109, 40, 217, .85)',
                    borderRadius: 8,
                    maxBarThickness: 34
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { callback: function (v) { return 'Rp ' + Number(v).toLocaleString('id-ID'); } } },
                    x: { grid: { display: false } }
                }
            }
        });
    })();
</script>
@endpush
