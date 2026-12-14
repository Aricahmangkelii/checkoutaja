<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ManagesProducts;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    use ManagesProducts;

    public function index()
    {
        $stats = [
            'products' => Product::count(),
            'active_products' => Product::where('is_active', true)->count(),
            'orders' => Order::count(),
            'transactions' => (float) Order::revenue()->sum('total_amount'),
            'paid_orders' => Order::revenue()->count(),
            'month_revenue' => (float) Order::revenue()->where('created_at', '>=', now()->startOfMonth())->sum('total_amount'),
            'pending' => Order::where('status', 'Menunggu Pembayaran')->count(),
            'processing' => Order::where('status', 'Diproses')->count(),
            'completed' => Order::where('status', 'Selesai')->count(),
            'users' => User::count(),
        ];

        // Penjualan 14 hari terakhir (hanya pesanan dibayar & tidak dibatalkan).
        $start = now()->subDays(13)->startOfDay();
        $rows = Order::revenue()
            ->where('created_at', '>=', $start)
            ->selectRaw('DATE(created_at) as d, SUM(total_amount) as total')
            ->groupBy('d')
            ->pluck('total', 'd');

        $chartLabels = [];
        $chartValues = [];
        for ($i = 0; $i < 14; $i++) {
            $date = $start->copy()->addDays($i);
            $chartLabels[] = $date->format('d M');
            $chartValues[] = (float) ($rows[$date->toDateString()] ?? 0);
        }

        $recentOrders = Order::with('user')->withCount('items')->latest()->take(8)->get();

        return view('admin.dashboard', compact('stats', 'chartLabels', 'chartValues', 'recentOrders'));
    }

    public function products(Request $request)
    {
        $query = Product::with(['category', 'user', 'images']);

        if ($q = trim((string) $request->query('q'))) {
            $query->where('name', 'like', "%{$q}%");
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->query('category'));
        }

        match ($request->query('status')) {
            'aktif' => $query->where('is_active', true),
            'nonaktif' => $query->where('is_active', false),
            default => null,
        };

        match ($request->query('owner')) {
            'admin' => $query->whereHas('user', fn ($u) => $u->where('role', 'admin')),
            'user' => $query->whereHas('user', fn ($u) => $u->where('role', '!=', 'admin')),
            default => null,
        };

        $products = $query->latest()->paginate(15)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function createProduct()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.create-product', compact('categories'));
    }

    public function storeProduct(Request $request)
    {
        $validated = $this->validateProduct($request);

        $product = Product::create($this->productData($validated, null, auth()->id()));
        $this->saveProductImage($product, $request, false);

        return redirect()->route('admin.products.index')->with('success', 'Produk baru berhasil ditambahkan!');
    }

    public function editProduct(Product $product)
    {
        $product->load('images', 'user');
        $categories = Category::orderBy('name')->get();

        return view('admin.edit-product', compact('product', 'categories'));
    }

    public function updateProduct(Request $request, Product $product)
    {
        $validated = $this->validateProduct($request);

        $product->update($this->productData($validated, $product));
        $this->saveProductImage($product, $request, true);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui!');
    }

    public function toggleProduct(Product $product)
    {
        $product->update(['is_active' => !$product->is_active]);

        return back()->with('success', 'Produk "' . $product->name . '" sekarang ' . ($product->is_active ? 'aktif.' : 'nonaktif.'));
    }

    public function destroyProduct(Product $product)
    {
        if ($reason = $this->deleteBlockedReason($product)) {
            return back()->with('error', $reason);
        }

        $product->load('images');
        $this->deleteProductImages($product);
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus!');
    }
}
