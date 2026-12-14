<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Riwayat pesanan milik pembeli yang sedang login. */
class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::where('user_id', $request->user()->id)
            ->withCount('items')
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(Request $request, Order $order)
    {
        $this->authorizeOrder($request, $order);
        $order->load(['items.product', 'items.seller', 'seller.umkmProfile']);

        return view('orders.show', compact('order'));
    }

    public function cancel(Request $request, Order $order)
    {
        $this->authorizeOrder($request, $order);

        try {
            DB::transaction(function () use ($order) {
                $locked = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

                if ($locked->status !== 'Menunggu Pembayaran' || $locked->payment_status !== 'Belum Dibayar') {
                    throw new \DomainException('Pesanan ini sudah diproses sehingga tidak bisa dibatalkan sendiri. Hubungi admin.');
                }

                $locked->applyStatus('Dibatalkan');
                $locked->save();
            });
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Pesanan dibatalkan dan stok produk dikembalikan.');
    }

    private function authorizeOrder(Request $request, Order $order): void
    {
        abort_unless((int) $order->user_id === (int) $request->user()->id, 404);
    }
}
