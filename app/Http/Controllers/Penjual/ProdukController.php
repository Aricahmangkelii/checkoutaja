<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Concerns\ManagesProducts;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

/**
 * Kelola produk oleh penjual (UMKM disetujui).
 * Penjual hanya bisa melihat dan mengubah produk miliknya sendiri.
 */
class ProdukController extends Controller
{
    use ManagesProducts;

    public function index(Request $request)
    {
        $base = Product::where('user_id', $request->user()->id);

        $stats = [
            'total'  => (clone $base)->count(),
            'aktif'  => (clone $base)->where('is_active', true)->count(),
            'habis'  => (clone $base)->where('stock', '<', 1)->count(),
        ];

        $query = Product::with(['category', 'images'])->where('user_id', $request->user()->id);

        if ($q = trim((string) $request->query('q'))) {
            $query->where('name', 'like', "%{$q}%");
        }

        match ($request->query('status')) {
            'aktif'    => $query->where('is_active', true),
            'nonaktif' => $query->where('is_active', false),
            default    => null,
        };

        $products = $query->latest()->paginate(10)->withQueryString();

        return view('penjual.produk.index', compact('products', 'stats'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('penjual.produk.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateProduct($request);

        $product = Product::create($this->productData($validated, null, $request->user()->id));
        $this->saveProductImage($product, $request, false);

        return redirect()->route('penjual.produk.index')->with('success', 'Produk baru berhasil ditambahkan!');
    }

    public function edit(Request $request, Product $product)
    {
        $this->ensureOwner($request, $product);

        $product->load('images');
        $categories = Category::orderBy('name')->get();

        return view('penjual.produk.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $this->ensureOwner($request, $product);

        $validated = $this->validateProduct($request);

        $product->update($this->productData($validated, $product));
        $this->saveProductImage($product, $request, true);

        return redirect()->route('penjual.produk.index')->with('success', 'Produk berhasil diperbarui!');
    }

    public function toggle(Request $request, Product $product)
    {
        $this->ensureOwner($request, $product);

        $product->update(['is_active' => ! $product->is_active]);

        return back()->with('success', 'Produk "' . $product->name . '" sekarang ' . ($product->is_active ? 'aktif.' : 'nonaktif.'));
    }

    public function destroy(Request $request, Product $product)
    {
        $this->ensureOwner($request, $product);

        if ($reason = $this->deleteBlockedReason($product)) {
            return back()->with('error', $reason);
        }

        $product->load('images');
        $this->deleteProductImages($product);
        $product->delete();

        return redirect()->route('penjual.produk.index')->with('success', 'Produk berhasil dihapus!');
    }

    /** Produk milik penjual lain dianggap tidak ada (404), bukan 403, agar tidak membocorkan keberadaannya. */
    protected function ensureOwner(Request $request, Product $product): void
    {
        abort_unless($product->isOwnedBy($request->user()), 404);
    }
}
