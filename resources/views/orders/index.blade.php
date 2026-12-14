@extends('layouts.app')

@section('title', 'Pesanan Saya - CheckoutAja')

@section('content')
<h2 class="fw-bold mb-4"><i class="fas fa-receipt text-primary-custom me-2"></i>Pesanan Saya</h2>

<div class="card p-4 bg-white shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr><th>No. Invoice</th><th>Tanggal</th><th>Item</th><th>Total</th><th>Pembayaran</th><th>Status</th><th></th></tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td class="fw-bold">{{ $order->invoice_number }}</td>
                        <td class="small text-muted">{{ $order->created_at->format('d M Y H:i') }}</td>
                        <td>{{ $order->items_count }}</td>
                        <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        <td><span class="badge {{ $order->paymentBadge() }}">{{ $order->payment_status }}</span></td>
                        <td><span class="badge {{ $order->statusBadge() }}">{{ $order->status }}</span></td>
                        <td class="text-end"><a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-primary">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">Anda belum pernah membuat pesanan. <a href="{{ route('products.index') }}">Mulai belanja</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $orders->links() }}</div>
</div>
@endsection
