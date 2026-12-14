<?php

namespace App\Http\Controllers\Concerns;

use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/** Logika CRUD produk yang dipakai bersama oleh panel Admin dan panel Penjual. */
trait ManagesProducts
{
    protected function validateProduct(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'price' => ['required', 'numeric', 'min:1', 'max:9999999999'],
            'stock' => ['required', 'integer', 'min:0', 'max:1000000'],
            'city' => ['nullable', 'string', 'max:100'],
            'province' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:5000'],
            'is_active' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }

    /** Susun data siap simpan. $ownerId hanya diisi saat produk baru dibuat. */
    protected function productData(array $v, ?Product $product = null, ?int $ownerId = null): array
    {
        $data = [
            'name' => $v['name'],
            'category_id' => $v['category_id'],
            'price' => $v['price'],
            'stock' => $v['stock'],
            'city' => $v['city'] ?? null,
            'province' => $v['province'] ?? null,
            'description' => $v['description'] ?? '',
        ];

        if ($product === null) {
            $data['slug'] = Str::slug($v['name']) . '-' . Str::lower(Str::random(5));
            $data['user_id'] = $ownerId;
            $data['is_active'] = array_key_exists('is_active', $v) && $v['is_active'] !== null ? (bool) $v['is_active'] : true;
        } else {
            $data['slug'] = Str::slug($v['name']) . '-' . $product->id;
            if (array_key_exists('is_active', $v) && $v['is_active'] !== null) {
                $data['is_active'] = (bool) $v['is_active'];
            }
        }

        return $data;
    }

    /** Produk yang pernah dipesan tidak boleh dihapus (riwayat transaksi ikut hilang). */
    protected function deleteBlockedReason(Product $product): ?string
    {
        if (OrderItem::where('product_id', $product->id)->exists()) {
            return 'Produk ini sudah pernah dipesan sehingga tidak bisa dihapus (riwayat transaksi harus tetap utuh). Nonaktifkan saja produknya.';
        }

        return null;
    }

    protected function deleteProductImages(Product $product): void
    {
        foreach ($product->images as $img) {
            $oldPath = $img->path ?? $img->image_path ?? $img->image ?? $img->url ?? null;
            if ($oldPath && !str_starts_with((string) $oldPath, 'http')) {
                Storage::disk('public')->delete($oldPath);
            }
            $img->delete();
        }
    }

    protected function saveProductImage(Product $product, Request $request, bool $replaceOld = false): void
    {
        if (!$request->hasFile('image')) {
            return;
        }

        $path = $request->file('image')->store('products', 'public');

        if (method_exists($product, 'images')) {
            try {
                $relation = $product->images();
                $relatedModel = $relation->getRelated();
                $table = $relatedModel->getTable();
                $columns = Schema::getColumnListing($table);

                if ($replaceOld) {
                    $this->deleteProductImages($product);
                }

                $payload = [];
                foreach (['path', 'image_path', 'image', 'url'] as $col) {
                    if (in_array($col, $columns, true)) {
                        $payload[$col] = $path;
                        break;
                    }
                }

                if (in_array('is_primary', $columns, true)) {
                    $payload['is_primary'] = true;
                }

                if (empty($payload) && count($columns) > 0) {
                    foreach ($columns as $col) {
                        if (!in_array($col, ['id', $relation->getForeignKeyName(), 'created_at', 'updated_at'], true)) {
                            $payload[$col] = $path;
                            break;
                        }
                    }
                }

                if (!empty($payload)) {
                    $relation->create($payload);
                    return;
                }
            } catch (\Throwable $e) {
                // Struktur tabel gambar berbeda: lanjut ke fallback di bawah.
            }
        }

        if (Schema::hasColumn('products', 'image')) {
            if ($replaceOld && $product->image && !str_starts_with((string) $product->image, 'http')) {
                Storage::disk('public')->delete($product->image);
            }
            $product->update(['image' => $path]);
        }
    }
}
