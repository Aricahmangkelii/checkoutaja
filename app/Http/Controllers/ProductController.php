<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'user', 'images']);
        $query->where('is_active', true); // produk nonaktif tidak tampil di katalog
        $query->notOwnedBy(auth()->user()); // produk milik sendiri tidak bisa dibeli, jadi tidak ditampilkan di katalog

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $categoryKey = $request->category;
            $query->whereHas('category', function ($q) use ($categoryKey) {
                $q->where('slug', $categoryKey)->orWhere('id', $categoryKey);
            });
        }

        if ($request->filled('province') && $request->province !== 'all' && Schema::hasColumn('products', 'province')) {
            $query->where('province', $request->province);
        }

        match ($request->get('sort', 'terbaru')) {
            'terlaris' => Schema::hasColumn('products', 'sold_count')
                ? $query->orderByDesc('sold_count')->latest()
                : $query->latest(),
            'harga_terbaik' => $query->orderBy('price', 'asc'),
            default => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::orderBy('name')->get();

        $provinces = Schema::hasColumn('products', 'province')
            ? Product::whereNotNull('province')
                ->where('province', '!=', '')
                ->distinct()
                ->orderBy('province')
                ->pluck('province')
            : collect();

        return view('products.index', compact('products', 'categories', 'provinces'));
    }

    public function show($id)
    {
        $product = Product::with(['category', 'user', 'images'])->findOrFail($id);

        // Produk nonaktif hanya bisa dilihat pemiliknya dan admin.
        if (!$product->is_active) {
            $viewer = auth()->user();
            abort_unless($viewer && ($viewer->isAdmin() || $product->isOwnedBy($viewer)), 404);
        }

        return view('products.show', compact('product'));
    }
}