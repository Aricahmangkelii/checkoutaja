<?php

namespace App\Services;

use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * Satu-satunya tempat aturan "boleh dibeli atau tidak".
 * Dipakai oleh halaman keranjang, halaman checkout, dan proses checkout (store).
 */
class CheckoutValidator
{
    /**
     * @param  Collection  $items     CartItem
     * @param  Collection|null  $products  (opsional) produk segar keyed by id, mis. hasil lockForUpdate
     * @return array<int,string>  cart_item_id => pesan masalah
     */
    public function problems(Collection $items, ?User $user, ?Collection $products = null): array
    {
        $problems = [];

        foreach ($items as $item) {
            $product = $this->productOf($item, $products);

            if (!$product) {
                $problems[$item->id] = 'Produk ini sudah tidak tersedia.';
                continue;
            }

            if ($product->isOwnedBy($user)) {
                $problems[$item->id] = Product::OWN_PRODUCT_MESSAGE;
                continue;
            }

            if (!$product->is_active) {
                $problems[$item->id] = 'Produk ini sedang tidak dijual.';
                continue;
            }

            if ((int) $item->quantity < 1) {
                $problems[$item->id] = 'Jumlah produk tidak valid.';
                continue;
            }

            if ((int) $product->stock < 1) {
                $problems[$item->id] = 'Stok produk habis.';
            } elseif ((int) $product->stock < (int) $item->quantity) {
                $problems[$item->id] = "Stok tersisa hanya {$product->stock}, jumlah di keranjang {$item->quantity}.";
            }
        }

        return $problems;
    }

    /** Ringkas daftar masalah menjadi satu kalimat untuk notifikasi. */
    public function toSentence(Collection $items, array $problems, ?Collection $products = null): string
    {
        $parts = [];

        foreach ($problems as $itemId => $message) {
            $item = $items->firstWhere('id', $itemId);
            $name = $item ? ($this->productOf($item, $products)?->name ?? 'Produk') : 'Produk';
            $parts[] = "{$name}: {$message}";
        }

        return implode(' | ', $parts);
    }

    private function productOf($item, ?Collection $products): ?Product
    {
        return $products ? $products->get($item->product_id) : $item->product;
    }
}
