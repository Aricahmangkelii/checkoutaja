<?php

namespace App\Http\Controllers;

use App\Exceptions\CheckoutException;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Services\CheckoutValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function __construct(private CheckoutValidator $validator)
    {
    }

    public function index(Request $request)
    {
        $user = $request->user();
        $cart = Cart::with(['items.product.primaryImage', 'items.product.user'])
            ->where('user_id', $user->id)
            ->first();

        $items = $cart ? $cart->items : collect();
        $problems = $this->validator->problems($items, $user);

        return view('cart.index', compact('cart', 'items', 'problems'));
    }

    public function add(Request $request, Product $product)
    {
        $user = $request->user();
        $qty = max(1, (int) $request->input('quantity', 1));

        // Validasi di backend: tombol yang disembunyikan di tampilan tidak cukup.
        if ($product->isOwnedBy($user)) {
            return $this->reject($request, Product::OWN_PRODUCT_MESSAGE, 403);
        }

        if (!$product->is_active) {
            return $this->reject($request, 'Produk ini sedang tidak dijual.', 422);
        }

        try {
            DB::transaction(function () use ($user, $product, $qty) {
                $cart = Cart::firstOrCreate(['user_id' => $user->id]);
                Cart::whereKey($cart->id)->lockForUpdate()->first();

                $fresh = Product::findOrFail($product->id);
                $item = CartItem::where('cart_id', $cart->id)->where('product_id', $fresh->id)->first();
                $current = $item ? (int) $item->quantity : 0;

                if ((int) $fresh->stock < 1) {
                    throw new CheckoutException('Stok produk habis.');
                }

                if ($current + $qty > (int) $fresh->stock) {
                    throw new CheckoutException("Jumlah melebihi stok. Stok tersedia {$fresh->stock}, sudah ada di keranjang Anda {$current}.");
                }

                if ($item) {
                    $item->update(['quantity' => $current + $qty]);
                } else {
                    CartItem::create([
                        'cart_id' => $cart->id,
                        'product_id' => $fresh->id,
                        'quantity' => $qty,
                    ]);
                }
            });
        } catch (CheckoutException $e) {
            return $this->reject($request, $e->getMessage(), 422);
        }

        return redirect()->route('cart.index')->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request, CartItem $item)
    {
        $this->authorizeItem($request, $item);

        $qty = (int) $request->input('quantity');
        $product = $item->product;

        if ($qty < 1) {
            return $this->reject($request, 'Jumlah minimal 1. Gunakan tombol hapus untuk mengeluarkan produk.', 422);
        }

        if (!$product) {
            return $this->reject($request, 'Produk ini sudah tidak tersedia.', 422);
        }

        if ($product->isOwnedBy($request->user())) {
            return $this->reject($request, Product::OWN_PRODUCT_MESSAGE, 403);
        }

        if ($qty > (int) $product->stock) {
            return $this->reject($request, "Stok {$product->name} tersisa {$product->stock}.", 422);
        }

        $item->update(['quantity' => $qty]);

        return back()->with('success', 'Jumlah keranjang diperbarui.');
    }

    public function remove(Request $request, CartItem $item)
    {
        $this->authorizeItem($request, $item);
        $item->delete();

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }

    /** Item keranjang hanya boleh diubah oleh pemilik keranjangnya. */
    private function authorizeItem(Request $request, CartItem $item): void
    {
        $item->loadMissing('cart');
        abort_unless($item->cart && (int) $item->cart->user_id === (int) $request->user()->id, 404);
    }

    private function reject(Request $request, string $message, int $status)
    {
        if ($request->expectsJson()) {
            return response()->json(['message' => $message], $status);
        }

        return back()->with('error', $message);
    }
}
