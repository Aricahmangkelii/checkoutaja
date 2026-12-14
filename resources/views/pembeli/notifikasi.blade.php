@extends('layouts.pembeli')

@section('title', 'Notifikasi')

@section('content')
<h4 class="fw-bold mb-1">Notifikasi</h4>
<div class="small text-muted mb-3">Perkembangan terbaru dari pesanan Anda.</div>

<div class="box">
    @forelse($orders as $order)
        @php
            [$ikon, $pesan] = match ($order->status) {
                'Menunggu Pembayaran' => ['💳', 'menunggu pembayaran Anda sebesar Rp ' . number_format($order->total_amount, 0, ',', '.') . '.'],
                'Menunggu Konfirmasi' => ['🕒', 'menunggu konfirmasi dari admin.'],
                'Diproses'            => ['⏳', 'sedang diproses oleh penjual.'],
                'Dikirim'             => ['🚚', 'sedang dalam pengiriman.'],
                'Selesai'             => ['✅', 'sudah selesai. Terima kasih sudah berbelanja!'],
                'Dibatalkan'          => ['❌', 'dibatalkan.'],
                default               => ['📦', 'berstatus ' . $order->status . '.'],
            };
        @endphp
        <a href="{{ route('orders.show', $order) }}" class="d-flex gap-3 text-decoration-none text-dark py-3 {{ ! $loop->last ? 'border-bottom' : '' }}">
            <div class="fs-4 lh-1">{{ $ikon }}</div>
            <div class="flex-grow-1">
                <div class="small">Pesanan <span class="fw-semibold">{{ $order->invoice_number }}</span> {{ $pesan }}</div>
                <div class="text-muted" style="font-size:.72rem;">{{ $order->updated_at->format('d M Y H:i') }}</div>
            </div>
            <span class="badge align-self-start {{ $order->statusBadge() }}">{{ $order->status }}</span>
        </a>
    @empty
        <div class="text-center text-muted py-4">
            <div class="fs-1 mb-2">🔔</div>
            Belum ada notifikasi. Notifikasi pesanan akan muncul di sini.
        </div>
    @endforelse
</div>
@endsection