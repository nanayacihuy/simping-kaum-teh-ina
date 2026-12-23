<?php

namespace App\Models;

use App\Models\Concerns\HasEncryptedRouteKey;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Tabel orders: pesanan online dan offline. */
class Order extends Model
{
    use HasEncryptedRouteKey;

    public const SOURCE_ONLINE = 'online';
    public const SOURCE_OFFLINE = 'offline';
    public const STATUS_DONE = 'selesai';
    public const STATUS_CANCELLED = 'dibatalkan';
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

    // $guarded kosong = semua kolom boleh diisi; controller hanya mengirim data hasil validasi
    protected $guarded = [];

    protected $casts = ['ordered_at' => 'datetime', 'total' => 'decimal:2'];

    // Relasi: satu pesanan punya banyak rincian produk
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Pesanan yang dihitung sebagai pemasukan: pembayaran "Sudah Dibayar" dan tidak dibatalkan.
     * Pesanan "Belum Dibayar" tidak pernah dihitung. Berlaku sama untuk online & offline.
     */
    public function scopeCounted($query)
    {
        return $query->where('payment_status', self::PAID)->where('status', '!=', self::STATUS_CANCELLED);
    }

    // Format angka menjadi "Rp 15.000"
    public static function rupiah(float|int|string|null $amount): string
    {
        return 'Rp '.number_format((float) $amount, 0, ',', '.');
    }

    // Accessor di bawah mengubah nilai database menjadi teks / warna untuk tampilan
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
        // Ambil angkanya saja
        $number = preg_replace('/\D+/', '', (string) $this->customer_phone);
        if ($number === '') {
            return null;
        }
        // Awalan 0 diganti kode negara 62
        if (str_starts_with($number, '0')) {
            return '62'.substr($number, 1);
        }

        return $number;
    }
}
