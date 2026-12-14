<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function sales(Request $request)
    {
        $to = $this->parseDate($request->query('to')) ?? now();
        $from = $this->parseDate($request->query('from')) ?? $to->copy()->subDays(29);

        if ($from->gt($to)) {
            [$from, $to] = [$to->copy(), $from->copy()];
        }

        $start = $from->copy()->startOfDay();
        $end = $to->copy()->endOfDay();

        $base = Order::revenue()->whereBetween('created_at', [$start, $end]);

        $daily = (clone $base)
            ->selectRaw('DATE(created_at) as tanggal, COUNT(*) as jumlah, SUM(total_amount) as total')
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        $orderCount = (int) $daily->sum('jumlah');
        $revenue = (float) $daily->sum('total');
        $average = $orderCount > 0 ? $revenue / $orderCount : 0;

        $topProducts = OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->where('orders.payment_status', 'Dibayar')
            ->where('orders.status', '!=', 'Dibatalkan')
            ->whereBetween('orders.created_at', [$start, $end])
            ->selectRaw('products.id as product_id, products.name as name, SUM(order_items.quantity) as qty, SUM(order_items.quantity * order_items.price) as omzet')
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('omzet')
            ->limit(10)
            ->get();

        if ($request->query('export') === 'csv') {
            $filename = 'laporan-penjualan-' . $from->toDateString() . '_' . $to->toDateString() . '.csv';

            return response()->streamDownload(function () use ($daily, $orderCount, $revenue) {
                $out = fopen('php://output', 'w');
                fwrite($out, "\xEF\xBB\xBF"); // BOM agar terbaca benar di Excel
                fputcsv($out, ['Tanggal', 'Jumlah Pesanan', 'Total Penjualan (Rp)']);
                foreach ($daily as $row) {
                    fputcsv($out, [$row->tanggal, $row->jumlah, (float) $row->total]);
                }
                fputcsv($out, ['TOTAL', $orderCount, $revenue]);
                fclose($out);
            }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
        }

        return view('admin.reports.sales', [
            'from' => $from,
            'to' => $to,
            'daily' => $daily,
            'orderCount' => $orderCount,
            'revenue' => $revenue,
            'average' => $average,
            'topProducts' => $topProducts,
        ]);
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
