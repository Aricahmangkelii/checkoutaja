<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Schema;

class ProductImage extends Model
{
    protected $fillable = [
        'product_id',
        'path',
        'image_path',
        'image',
        'url',
        'is_primary',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /** Path mentah gambar, apa pun nama kolomnya (path / image_path / image / url). */
    public function getRawPathAttribute(): ?string
    {
        foreach (['path', 'image_path', 'image', 'url'] as $col) {
            if (!empty($this->attributes[$col])) {
                return $this->attributes[$col];
            }
        }

        return null;
    }

    /** URL siap pakai untuk <img>. */
    public function getImageUrlAttribute(): ?string
    {
        $raw = $this->raw_path;

        if (!$raw) {
            return null;
        }

        return str_starts_with($raw, 'http') ? $raw : asset('storage/' . ltrim($raw, '/'));
    }

    public static function create(array $attributes = [])
    {
        $instance = new static;
        $table = $instance->getTable();
        $mapped = [];

        $rawPath = $attributes['path']
            ?? $attributes['image_path']
            ?? $attributes['image']
            ?? $attributes['url']
            ?? null;

        if ($rawPath !== null) {
            foreach (['path', 'image_path', 'image', 'url'] as $col) {
                if (Schema::hasColumn($table, $col)) {
                    $mapped[$col] = $rawPath;
                    break;
                }
            }
        }

        if (isset($attributes['is_primary']) && Schema::hasColumn($table, 'is_primary')) {
            $mapped['is_primary'] = $attributes['is_primary'];
        }

        foreach ($attributes as $key => $value) {
            if (!array_key_exists($key, $mapped) && Schema::hasColumn($table, $key)) {
                $mapped[$key] = $value;
            }
        }

        $query = static::query();
        if (method_exists($query, 'getParent') && $query->getParent()) {
            $foreignKey = $query->getForeignKeyName();
            if (Schema::hasColumn($table, $foreignKey)) {
                $mapped[$foreignKey] = $query->getParent()->getKey();
            }
        }

        return $query->create($mapped);
    }
}
