@extends('layouts.pembeli')

@section('title', 'Dashboard')

@section('content')
@php $namaDepan = \Illuminate\Support\Str::before(trim(auth()->user()->name), ' '); @endphp

{{-- Ajakan jadi penjual --}}
@php $umkm = auth()->user()->umkmProfile; @endphp
@if(! $umkm)
    <div class="banner-jual mb-3">
        <div class="ic"><i class="fas fa-cart-shopping"></i></div>
        <div class="flex-grow-1">
            <div class="tt">“Punya Produk atau Jasa bisa jual di CheckoutAja klik tombol daftar sekarang! 🚀</div>
            <div class="st">Raih lebih banyak pelanggan dengan mendaftar sebagai penjual. Gratis &amp; mudah!</div>
        </div>
        <a href="{{ route('umkm.create') }}" class="btn">Daftar Sekarang</a>
    </div>
@elseif($umkm->isApproved())
    <div class="banner-jual mb-3">
        <div class="ic"><i class="fas fa-store"></i></div>
        <div class="flex-grow-1">
            <div class="tt">{{ $umkm->nama_umkm }}</div>
            <div class="st">UMKM Anda sudah disetujui. Yuk kelola produk dan mulai berjualan!</div>
        </div>
        <a href="{{ route('penjual.produk.index') }}" class="btn">Kelola Produk</a>
    </div>
@elseif($umkm->status === 'Ditolak')
    <div class="banner-jual mb-3" style="background:#DC3545;">
        <div class="ic"><i class="fas fa-circle-xmark"></i></div>
        <div class="flex-grow-1">
            <div class="tt">Pendaftaran UMKM "{{ $umkm->nama_umkm }}" ditolak</div>
            <div class="st">{{ $umkm->catatan ? 'Alasan: ' . $umkm->catatan : 'Perbaiki data Anda lalu kirim ulang untuk diverifikasi.' }}</div>
        </div>
        <a href="{{ route('umkm.create') }}" class="btn">Perbaiki Data</a>
    </div>
@else
    <div class="banner-jual mb-3" style="background:#F59E0B;">
        <div class="ic"><i class="fas fa-hourglass-half"></i></div>
        <div class="flex-grow-1">
            <div class="tt">{{ $umkm->nama_umkm }}</div>
            <div class="st">Pendaftaran penjual Anda sedang menunggu verifikasi admin.</div>
        </div>
        <a href="{{ route('umkm.create') }}" class="btn">Lihat Data UMKM</a>
    </div>
@endif

{{-- Sapaan --}}
<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
    <div>
        <h4 class="fw-bold mb-0">Halo, {{ $namaDepan }}!</h4>
        <div class="small text-muted">Belanja dengan tenang di CheckoutAja</div>
    </div>
    <a href="{{ route('home') }}" class="btn btn-brand btn-sm px-3 py-2">🛍️ Belanja Lagi</a>
</div>

{{-- Total pengeluaran --}}
<div class="card-total mb-3">
    <div>
        <div class="lb">Total Pengeluaran Anda</div>
        <div class="vl">Rp {{ number_format($totalSpent, 0, ',', '.') }}</div>
        <div class="sb">Update otomatis setiap pembelian baru</div>
    </div>
    <div class="ic d-none d-sm-flex"><i class="fas fa-credit-card"></i></div>
</div>

{{-- Statistik pesanan --}}
<div class="row g-3 mb-3">
    <div class="col-6 col-md-3">
        <div class="stat" style="border-left-color:#2F80ED;">
            <div class="em">📦</div><div class="lb">Total Pesanan</div><div class="vl">{{ $totalOrders }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat" style="border-left-color:#F2B01E;">
            <div class="em">⏳</div><div class="lb">Diproses</div><div class="vl">{{ $diproses }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat" style="border-left-color:#A855F7;">
            <div class="em">🚚</div><div class="lb">Dikirim</div><div class="vl">{{ $dikirim }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat" style="border-left-color:#16A34A;">
            <div class="em">✅</div><div class="lb">Selesai</div><div class="vl">{{ $selesai }}</div>
        </div>
    </div>
</div>

{{-- Keranjang --}}
<div class="box box-cart mb-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="fw-semibold">🛒 Keranjang Saya</div>
        <a href="{{ route('cart.index') }}" class="link-brand">Buka Keranjang →</a>
    </div>
    <div class="row g-3">
        <div class="col-md-6"><div class="mini"><div class="lb">Total Item</div><div class="vl">{{ $cartCount }}</div></div></div>
        <div class="col-md-6"><div class="mini"><div class="lb">Estimasi Total</div><div class="vl" style="color: var(--brand);">Rp {{ number_format($cartTotal, 0, ',', '.') }}</div></div></div>
    </div>
    @if($cartCount === 0)
        <div class="small text-muted mt-3">Keranjang masih kosong. Tambahkan produk dari halaman beranda atau detail produk.</div>
    @endif
</div>

{{-- Pesanan terbaru --}}
<div class="box">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="fw-semibold">🧾 Pesanan Terbaru</div>
        <a href="{{ route('orders.index') }}" class="link-brand">Lihat Semua →</a>
    </div>

    @if($recentOrders->isEmpty())
        <div class="small text-muted">Belum ada pesanan. Yuk mulai belanja produk UMKM favorit Anda!</div>
    @else
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr><th>Invoice</th><th>Tanggal</th><th class="text-end">Total</th><th>Pembayaran</th><th>Status</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach($recentOrders as $order)
                        <tr>
                            <td class="fw-semibold">{{ $order->invoice_number }}</td>
                            <td class="small">{{ $order->created_at->format('d M Y') }}</td>
                            <td class="text-end">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                            <td><span class="badge {{ $order->paymentBadge() }}">{{ $order->payment_status }}</span></td>
                            <td><span class="badge {{ $order->statusBadge() }}">{{ $order->status }}</span></td>
                            <td class="text-end"><a href="{{ route('orders.show', $order) }}" class="link-brand">Detail</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection