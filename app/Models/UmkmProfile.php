<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UmkmProfile extends Model
{
    public const STATUSES = ['Menunggu', 'Disetujui', 'Ditolak'];

    protected $guarded = ['id', 'user_id', 'status', 'catatan', 'diverifikasi_pada'];

    protected function casts(): array
    {
        return [
            'diverifikasi_pada' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function isApproved(): bool
    {
        return $this->status === 'Disetujui';
    }

    public function statusBadge(): string
    {
        return match ($this->status) {
            'Disetujui' => 'bg-success',
            'Ditolak'   => 'bg-danger',
            default     => 'bg-warning text-dark',
        };
    }
}
