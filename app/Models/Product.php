<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Product extends Model
{
    public const OWN_PRODUCT_MESSAGE = 'Pembelian tidak dapat dilakukan karena Anda merupakan pemilik produk ini.';

    protected $fillable = [
        'name',
        'slug',
        'category_id',
        'user_id',
        'price',
        'stock',
        'city',
        'province',
        'description',
        'is_active',
        'sold_count',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class);
    }

    /** Foto utama = foto pertama yang diunggah (dipakai kartu produk di beranda). */
    public function primaryImage(): HasOne
    {
        return $this->hasOne(ProductImage::class)->oldestOfMany();
    }

    /** Sembunyikan produk milik akun tersebut (tidak bisa dibeli sendiri). Produk tanpa pemilik tetap tampil. */
    public function scopeNotOwnedBy($query, ?User $user)
    {
        if (!$user) {
            return $query;
        }

        return $query->where(function ($q) use ($user) {
            $q->whereNull('products.user_id')->orWhere('products.user_id', '!=', $user->id);
        });
    }

    /** True bila produk ini dibuat/dimiliki oleh akun tersebut (admin maupun pengguna biasa). */
    public function isOwnedBy(?User $user): bool
    {
        return $user !== null && (int) $this->user_id === (int) $user->id;
    }
}