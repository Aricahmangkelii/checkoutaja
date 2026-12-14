<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::query()->with('user')->withCount('items');

        if ($q = trim((string) $request->query('q'))) {
            $query->where(function ($w) use ($q) {
                $w->where('buyer_name', 'like', "%{$q}%")
                    ->orWhere('invoice_number', 'like', "%{$q}%")
                    ->orWhereHas('user', fn ($u) => $u->where('email', 'like', "%{$q}%")->orWhere('name', 'like', "%{$q}%"));
            });
        }

        if (in_array($request->query('status'), Order::STATUSES, true)) {
            $query->where('status', $request->query('status'));
        }

        if (in_array($request->query('payment'), Order::PAYMENT_STATUSES, true)) {
            $query->where('payment_status', $request->query('payment'));
        }

        if ($from = $this->parseDate($request->query('from'))) {
            $query->where('created_at', '>=', $from->startOfDay());
        }

        if ($to = $this->parseDate($request->query('to'))) {
            $query->where('created_at', '<=', $to->endOfDay());
        }

        $orders = $query->latest()->paginate(15)->withQueryString();
        $statusCounts = Order::select('status', DB::raw('COUNT(*) as c'))->groupBy('status')->pluck('c', 'status');

        return view('admin.orders.index', compact('orders', 'statusCounts'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.product', 'items.seller']);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate(['status' => ['required', 'in:' . implode(',', Order::STATUSES)]]);

        return $this->mutate($order, fn (Order $o) => $o->applyStatus($data['status']), 'Status pesanan diperbarui.');
    }

    public function updatePayment(Request $request, Order $order)
    {
        $data = $request->validate(['payment_status' => ['required', 'in:' . implode(',', Order::PAYMENT_OPTIONS)]]);

        return $this->mutate($order, fn (Order $o) => $o->applyPayment($data['payment_status']), 'Status pembayaran diperbarui.');
    }

    private function mutate(Order $order, \Closure $change, string $okMessage)
    {
        try {
            DB::transaction(function () use ($order, $change) {
                $locked = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
                $change($locked);
                $locked->save();
            });
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', $okMessage);
    }

    private function parseDate(?string $value): ?Carbon
    {
        if (!$value) {
            return null;
        }

        try {
            return Carbon::createFromFormat('Y-m-d', $value);
        } catch (\Throwable $e) {
            return null;
        }
    }
}
