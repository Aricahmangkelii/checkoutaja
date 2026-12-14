<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $guarded = ['id'];

    public const STATUSES = ['Menunggu Pembayaran', 'Menunggu Konfirmasi', 'Diproses', 'Dikirim', 'Selesai', 'Dibatalkan'];
    public const FINAL_STATUSES = ['Selesai', 'Dibatalkan'];
    public const PAYMENT_STATUSES = ['Belum Dibayar', 'Dibayar', 'Dikembalikan', 'Dibatalkan'];
    /** Pilihan yang boleh dipilih admin secara manual ("Dibatalkan" diisi otomatis saat pesanan dibatalkan). */
    public const PAYMENT_OPTIONS = ['Belum Dibayar', 'Dibayar', 'Dikembalikan'];
    public const PAYMENT_METHODS = ['Transfer Bank / Simulasi', 'QRIS', 'COD (Bayar di Tempat)', 'E-Wallet'];
    /** Metode untuk pesanan toko UMKM: pembeli membayar langsung ke penjual lewat chat WhatsApp. */
    public const PAYMENT_METHOD_CHAT = 'Chat WhatsApp Penjual';

    protected function casts(): array
    {
        return [
            'paid_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    /** Pesanan yang dihitung sebagai penjualan: sudah dibayar dan tidak dibatalkan. */
    public function scopeRevenue(Builder $query): Builder
    {
        return $query->where('payment_status', 'Dibayar')->where('status', '!=', 'Dibatalkan');
    }

    /** True bila pesanan berasal dari toko UMKM (pembayaran lewat chat penjual, bukan ke rekening admin). */
    public function isChatPayment(): bool
    {
        return $this->seller_id !== null;
    }

    /** Tautan WhatsApp pembeli -> penjual untuk membayar. Butuh relasi seller.umkmProfile dan items.product sudah dimuat. */
    public function whatsappToSeller(): ?string
    {
        $umkm = $this->seller?->umkmProfile;
        if (! $umkm || ! $umkm->phone) {
            return null;
        }

        $lines = $this->items->map(fn ($i) => '- ' . ($i->product->name ?? 'Produk') . ' x' . $i->quantity)->implode("\n");

        $text = "Halo {$umkm->nama_umkm}, saya {$this->buyer_name} ingin membayar pesanan {$this->invoice_number}.\n\n"
            . $lines . "\n\n"
            . 'Total: Rp ' . number_format($this->total_amount, 0, ',', '.') . "\n"
            . 'Mohon info cara pembayarannya. Terima kasih.';

        return 'https://wa.me/' . $umkm->phone . '?text=' . rawurlencode($text);
    }

    /** Tautan WhatsApp penjual -> pembeli (nomor dari data checkout). */
    public function whatsappToBuyer(): ?string
    {
        $phone = preg_replace('/\D+/', '', (string) $this->buyer_phone);
        if ($phone === '') {
            return null;
        }
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }

        $text = "Halo {$this->buyer_name}, terima kasih sudah memesan di CheckoutAja (pesanan {$this->invoice_number}, total Rp "
            . number_format($this->total_amount, 0, ',', '.') . '). Berikut informasi pembayarannya:';

        return 'https://wa.me/' . $phone . '?text=' . rawurlencode($text);
    }

    public function isFinal(): bool
    {
        return in_array($this->status, self::FINAL_STATUSES, true);
    }

    /**
     * Ubah status pesanan. Panggil di dalam DB::transaction pada baris yang sudah di-lock.
     *
     * @throws \DomainException
     */
    public function applyStatus(string $new): void
    {
        if (!in_array($new, self::STATUSES, true)) {
            throw new \DomainException('Status pesanan tidak valid.');
        }

        if ($new === $this->status) {
            return;
        }

        if ($this->isFinal()) {
            throw new \DomainException("Pesanan yang sudah berstatus {$this->status} tidak dapat diubah lagi.");
        }

        if ($new === 'Dibatalkan') {
            $this->restock();
            $this->payment_status = $this->payment_status === 'Dibayar' ? 'Dikembalikan' : 'Dibatalkan';
        }

        if ($new === 'Selesai' && $this->payment_status === 'Belum Dibayar') {
            $this->payment_status = 'Dibayar';
            $this->paid_at = now();
        }

        $this->status = $new;
    }

    /**
     * Ubah status pembayaran. Panggil di dalam DB::transaction pada baris yang sudah di-lock.
     *
     * @throws \DomainException
     */
    public function applyPayment(string $new): void
    {
        if (!in_array($new, self::PAYMENT_OPTIONS, true)) {
            throw new \DomainException('Status pembayaran tidak valid.');
        }

        if ($this->status === 'Dibatalkan') {
            throw new \DomainException('Pesanan sudah dibatalkan, status pembayaran tidak dapat diubah.');
        }

        if ($new === $this->payment_status) {
            return;
        }

        if ($new === 'Dibayar') {
            $this->paid_at = now();
            if (in_array($this->status, ['Menunggu Pembayaran', 'Menunggu Konfirmasi'], true)) {
                $this->status = 'Diproses';
            }
        } elseif ($new === 'Belum Dibayar') {
            $this->paid_at = null;
        }

        $this->payment_status = $new;
    }

    /** Kembalikan stok produk saat pesanan dibatalkan. */
    protected function restock(): void
    {
        foreach ($this->items()->with('product')->get() as $item) {
            $product = $item->product;
            if (!$product) {
                continue;
            }
            $product->increment('stock', $item->quantity);
            $product->decrement('sold_count', min((int) $item->quantity, (int) $product->sold_count));
        }
    }

    public function statusBadge(): string
    {
        return match ($this->status) {
            'Menunggu Pembayaran' => 'bg-warning text-dark',
            'Menunggu Konfirmasi' => 'bg-info text-dark',
            'Diproses' => 'bg-primary',
            'Dikirim' => 'bg-dark',
            'Selesai' => 'bg-success',
            'Dibatalkan' => 'bg-danger',
            default => 'bg-secondary',
        };
    }

    public function paymentBadge(): string
    {
        return match ($this->payment_status) {
            'Dibayar' => 'bg-success',
            'Belum Dibayar' => 'bg-warning text-dark',
            'Dikembalikan' => 'bg-info text-dark',
            'Dibatalkan' => 'bg-danger',
            default => 'bg-secondary',
        };
    }
}