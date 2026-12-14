@extends('layouts.admin')

@section('title', 'Laporan Penjualan')
@section('heading', 'Laporan Penjualan')

@section('content')
@php $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.'); @endphp

<div class="panel mb-3 p-3">
    <form method="GET" action="{{ route('admin.reports.sales') }}" class="row g-2 align-items-end">
        <div class="col-6 col-md-3">
            <label class="form-label small fw-semibold mb-1">Dari tanggal</label>
            <input type="date" name="from" value="{{ $from->toDateString() }}" class="form-control">
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label small fw-semibold mb-1">Sampai tanggal</label>
            <input type="date" name="to" value="{{ $to->toDateString() }}" class="form-control">
        </div>
        <div class="col-12 col-md-6 d-flex flex-wrap gap-2">
            <button class="btn btn-primary" type="submit"><i class="fas fa-filter me-1"></i>Terapkan</button>
            <a href="{{ route('admin.reports.sales', ['from' => $from->toDateString(), 'to' => $to->toDateString(), 'export' => 'csv']) }}" class="btn btn-outline-primary"><i class="fas fa-file-csv me-1"></i>Unduh CSV</a>
        </div>
    </form>
</div>

<div class="row g-3 mb-3">
    <div class="col-12 col-md-4">
        <div class="stat-card"><div class="stat-label">Total Penjualan</div><div class="stat-value">{{ $rp($revenue) }}</div></div>
    </div>
    <div class="col-6 col-md-4">
        <div class="stat-card"><div class="stat-label">Pesanan Terbayar</div><div class="stat-value">{{ number_format($orderCount) }}</div></div>
    </div>
    <div class="col-6 col-md-4">
        <div class="stat-card"><div class="stat-label">Rata-rata per Pesanan</div><div class="stat-value">{{ $rp($average) }}</div></div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="panel h-100">
            <div class="p-3 p-lg-4 pb-2"><h2 class="panel-title h6">Penjualan per Hari</h2></div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Tanggal</th><th class="text-center">Pesanan</th><th class="text-end">Total</th></tr></thead>
                    <tbody>
                        @forelse($daily as $row)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($row->tanggal)->format('d M Y') }}</td>
                                <td class="text-center">{{ $row->jumlah }}</td>
                                <td class="text-end">{{ $rp($row->total) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-4">Belum ada penjualan pada rentang ini.</td></tr>
                        @endforelse
                    </tbody>
                    @if($daily->count())
                        <tfoot><tr class="fw-bold"><td>Total</td><td class="text-center">{{ $orderCount }}</td><td class="text-end">{{ $rp($revenue) }}</td></tr></tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="panel h-100">
            <div class="p-3 p-lg-4 pb-2"><h2 class="panel-title h6">Produk Terlaris</h2></div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Produk</th><th class="text-center">Terjual</th><th class="text-end">Omzet</th></tr></thead>
                    <tbody>
                        @forelse($topProducts as $p)
                            <tr>
                                <td class="fw-semibold">{{ $p->name }}</td>
                                <td class="text-center">{{ $p->qty }}</td>
                                <td class="text-end">{{ $rp($p->omzet) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-4">Belum ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<p class="small text-muted mt-3 mb-0">Penjualan dihitung dari pesanan dengan pembayaran "Dibayar" dan status bukan "Dibatalkan".</p>
@endsection
