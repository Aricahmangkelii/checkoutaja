<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Pesanan masuk untuk penjual UMKM. Pembayaran dilakukan pembeli lewat chat penjual,
 * jadi penjual sendiri yang menandai pesanan dibayar dan memperbarui statusnya.
 */
class PesananController extends Controller
{
    /** Status yang boleh dipilih penjual secara manual. */
    private const SELLER_STATUSES = ['Diproses', 'Dikirim', 'Selesai', 'Dibatalkan'];

    public function index(Request $request)
    {
        $base = Order::where('seller_id', $request->user()->id);

        $statusCounts = (clone $base)->select('status', DB::raw('COUNT(*) as c'))->groupBy('status')->pluck('c', 'status');

        $query = (clone $base)->withCount('items');

        if ($q = trim((string) $request->query('q'))) {
            $query->where(function ($w) use ($q) {
                $w->where('buyer_name', 'like', "%{$q}%")->orWhere('invoice_number', 'like', "%{$q}%");
            });
        }

        if (in_array($request->query('status'), Order::STATUSES, true)) {
            $query->where('status', $request->query('status'));
        }

        $orders = $query->latest()->paginate(10)->withQueryString();

        return view('penjual.pesanan.index', compact('orders', 'statusCounts'));
    }

    public function show(Request $request, Order $order)
    {
        $this->ensureSeller($request, $order);
        $order->load(['items.product', 'user']);

        return view('penjual.pesanan.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $this->ensureSeller($request, $order);

        $data = $request->validate(['status' => ['required', 'in:' . implode(',', self::SELLER_STATUSES)]]);

        return $this->mutate($order, $request, fn (Order $o) => $o->applyStatus($data['status']), 'Status pesanan diperbarui.');
    }

    public function updatePayment(Request $request, Order $order)
    {
        $this->ensureSeller($request, $order);

        $data = $request->validate(['payment_status' => ['required', 'in:' . implode(',', Order::PAYMENT_OPTIONS)]]);

        return $this->mutate($order, $request, fn (Order $o) => $o->applyPayment($data['payment_status']), 'Status pembayaran diperbarui.');
    }

    private function mutate(Order $order, Request $request, \Closure $change, string $okMessage)
    {
        try {
            DB::transaction(function () use ($order, $request, $change) {
                $locked = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

                // Cek ulang kepemilikan pada baris yang sudah dikunci.
                abort_unless((int) $locked->seller_id === (int) $request->user()->id, 404);

                $change($locked);
                $locked->save();
            });
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', $okMessage);
    }

    /** Pesanan toko lain dianggap tidak ada (404). */
    private function ensureSeller(Request $request, Order $order): void
    {
        abort_unless((int) $order->seller_id === (int) $request->user()->id, 404);
    }
}
