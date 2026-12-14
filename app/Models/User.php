<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'address',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return strtolower((string) $this->role) === 'admin';
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    /** Penjual yang UMKM-nya sudah disetujui admin (admin tidak termasuk, punya panel sendiri). */
    public function isApprovedSeller(): bool
    {
        return ! $this->isAdmin() && (bool) $this->umkmProfile?->isApproved();
    }

    /** Akun non-admin yang punya data UMKM: produknya dibayar lewat chat WhatsApp penjual. */
    public function isUmkmOwner(): bool
    {
        return ! $this->isAdmin() && $this->umkmProfile !== null;
    }

    public function umkmProfile()
    {
        return $this->hasOne(UmkmProfile::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}