<?php

namespace App\Http\Controllers;

use App\Exceptions\CheckoutException;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Services\CheckoutValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CheckoutController extends Controller
{
    public function __construct(private CheckoutValidator $validator)
    {
    }

    public function index(Request $request)
    {
        $user = $request->user();
        $cart = Cart::with(['items.product.primaryImage', 'items.product.user.umkmProfile'])
            ->where('user_id', $user->id)
            ->first();

        $items = $cart ? $cart->items : collect();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja Anda kosong.');
        }

        $problems = $this->validator->problems($items, $user);
        if ($problems) {
            return redirect()->route('cart.index')->with('error', $this->validator->toSentence($items, $problems));
        }

        $total = $items->sum(fn ($i) => $i->product->price * $i->quantity);

        // Produk toko UMKM dibayar lewat chat penjual; produk lain (admin/platform) memakai metode pembayaran biasa.
        $umkmNames = $items
            ->map(fn ($i) => $i->product->user?->isUmkmOwner() ? $i->product->user->umkmProfile->nama_umkm : null)
            ->filter()->unique()->values();
        $hasPlatformItems = $items->contains(fn ($i) => ! ($i->product->user?->isUmkmOwner()));

        return view('checkout.index', compact('cart', 'items', 'total', 'umkmNames', 'hasPlatformItems'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'buyer_name' => ['required', 'string', 'max:255'],
            'buyer_phone' => ['required', 'string', 'max:20'],
            'shipping_address' => ['required', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:500'],
            // Tidak dikirim bila seluruh isi keranjang berasal dari toko UMKM.
            'payment_method' => ['nullable', Rule::in(Order::PAYMENT_METHODS)],
        ]);

        $user = $request->user();

        try {
            $orders = DB::transaction(function () use ($data, $user) {
                // Kunci keranjang: request ganda (klik dua kali) akan menunggu lalu melihat keranjang kosong.
                $cart = Cart::where('user_id', $user->id)->lockForUpdate()->first();
                if (!$cart) {
                    throw new CheckoutException('Keranjang belanja Anda kosong.');
                }

                $items = CartItem::where('cart_id', $cart->id)->lockForUpdate()->get();
                if ($items->isEmpty()) {
                    throw new CheckoutException('Keranjang belanja Anda kosong atau pesanan sudah diproses.');
                }

                // Ambil produk dari database (dikunci): harga & stok TIDAK pernah dipercaya dari request.
                $products = Product::whereIn('id', $items->pluck('product_id'))->lockForUpdate()->get()->keyBy('id');

                $problems = $this->validator->problems($items, $user, $products);
                if ($problems) {
                    throw new CheckoutException($this->validator->toSentence($items, $problems, $products));
                }

                // Pesanan dipecah per toko: tiap UMKM punya pesanan sendiri (dibayar lewat chat penjual),
                // sisanya (produk admin/platform) jadi satu pesanan dengan metode pembayaran biasa.
                $owners = User::with('umkmProfile')
                    ->whereIn('id', $products->pluck('user_id')->filter()->unique()->all())
                    ->get()->keyBy('id');

                $groups = $items->groupBy(function ($item) use ($products, $owners) {
                    $owner = $owners->get($products[$item->product_id]->user_id);

                    return ($owner && $owner->isUmkmOwner()) ? $owner->id : 0;
                });

                $created = [];

                foreach ($groups as $sellerId => $groupItems) {
                    $total = 0;
                    foreach ($groupItems as $item) {
                        $total += $products[$item->product_id]->price * $item->quantity;
                    }

                    $order = Order::create([
                        'invoice_number' => 'INV-' . now()->format('ymdHis') . '-' . strtoupper(Str::random(4)),
                        'user_id' => $user->id,
                        'seller_id' => $sellerId ?: null,
                        'buyer_name' => $data['buyer_name'],
                        'buyer_phone' => $data['buyer_phone'],
                        'shipping_address' => $data['shipping_address'],
                        'notes' => $data['notes'] ?? null,
                        'total_amount' => $total,
                        'status' => 'Menunggu Pembayaran',
                        'payment_method' => $sellerId
                            ? Order::PAYMENT_METHOD_CHAT
                            : ($data['payment_method'] ?? Order::PAYMENT_METHODS[0]),
                        'payment_status' => 'Belum Dibayar',
                    ]);

                    foreach ($groupItems as $item) {
                        $product = $products[$item->product_id];

                        OrderItem::create([
                            'order_id' => $order->id,
                            'product_id' => $product->id,
                            'seller_id' => $product->user_id,
                            'quantity' => $item->quantity,
                            'price' => $product->price,
                        ]);

                        $product->decrement('stock', $item->quantity);
                        $product->increment('sold_count', $item->quantity);
                    }

                    $created[] = $order;
                }

                CartItem::where('cart_id', $cart->id)->delete();

                return $created;
            });
        } catch (CheckoutException $e) {
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }

        if (count($orders) === 1) {
            $order = $orders[0];
            $pesan = $order->isChatPayment()
                ? 'Pesanan berhasil dibuat! Hubungi penjual lewat WhatsApp untuk melakukan pembayaran.'
                : 'Pesanan berhasil dibuat! Silakan lakukan pembayaran.';

            return redirect()->route('orders.show', $order)->with('success', $pesan);
        }

        return redirect()->route('orders.index')
            ->with('success', 'Pesanan dipisah menjadi ' . count($orders) . ' pesanan sesuai toko. Buka tiap pesanan untuk melihat cara pembayarannya.');
    }
}
