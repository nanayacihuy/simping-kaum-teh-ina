<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const SOURCE_ONLINE = 'online';
    public const SOURCE_OFFLINE = 'offline';
    public const STATUS_DONE = 'selesai';
    public const PAID = 'sudah_dibayar';

    public const SOURCES = ['online' => 'Online', 'offline' => 'Offline'];

    public const STATUSES = [
        'baru' => 'Baru',
        'dikonfirmasi' => 'Dikonfirmasi',
        'diproses' => 'Diproses',
        'siap' => 'Siap Diambil/Dikirim',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    public const PAYMENT_STATUSES = ['belum_dibayar' => 'Belum Dibayar', 'sudah_dibayar' => 'Sudah Dibayar'];

    public const PAYMENT_METHODS = ['tunai' => 'Tunai', 'transfer' => 'Transfer Bank', 'qris' => 'QRIS'];

    protected $guarded = [];

    protected $casts = ['ordered_at' => 'datetime', 'total' => 'decimal:2'];

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /** Hanya pesanan yang dihitung sebagai pendapatan: Selesai DAN Sudah Dibayar. */
    public function scopeCounted($query)
    {
        return $query->where('status', self::STATUS_DONE)->where('payment_status', self::PAID);
    }

    public static function rupiah(float|int|string|null $amount): string
    {
        return 'Rp '.number_format((float) $amount, 0, ',', '.');
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function getSourceLabelAttribute(): string
    {
        return self::SOURCES[$this->source] ?? $this->source;
    }

    public function getPaymentLabelAttribute(): string
    {
        return self::PAYMENT_STATUSES[$this->payment_status] ?? $this->payment_status;
    }

    public function getPaymentMethodLabelAttribute(): ?string
    {
        return $this->payment_method ? (self::PAYMENT_METHODS[$this->payment_method] ?? $this->payment_method) : null;
    }

    public function getStatusClassAttribute(): string
    {
        return match ($this->status) {
            'baru' => 'bg-amber-100 text-amber-800',
            'dikonfirmasi' => 'bg-blue-100 text-blue-800',
            'diproses' => 'bg-indigo-100 text-indigo-800',
            'siap' => 'bg-purple-100 text-purple-800',
            'selesai' => 'bg-green-100 text-green-800',
            default => 'bg-gray-200 text-gray-700',
        };
    }

    public function getPaymentClassAttribute(): string
    {
        return $this->payment_status === self::PAID ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-700';
    }

    /** Nomor WhatsApp pelanggan format 62..., atau null bila kosong. */
    public function getWhatsappAttribute(): ?string
    {
        $n = preg_replace('/\D+/', '', (string) $this->customer_phone);
        if ($n === '') {
            return null;
        }
        if (str_starts_with($n, '0')) {
            return '62'.substr($n, 1);
        }

        return $n;
    }
}
