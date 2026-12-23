<?php

namespace App\Models;

use App\Models\Concerns\HasEncryptedRouteKey;
use Illuminate\Database\Eloquent\Model;

/** Tabel products: katalog produk. */
class Product extends Model
{
    use HasEncryptedRouteKey;

    protected $guarded = [];

    protected $casts = ['price' => 'decimal:2', 'is_active' => 'boolean'];

    // Scope: dipanggil dengan Product::active()
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Accessor: dipanggil dengan $product->image_url
    public function getImageUrlAttribute(): string
    {
        return media_url($this->image_path);
    }

    /** "Rp 15.000" atau null bila harga belum diisi. */
    public function getPriceLabelAttribute(): ?string
    {
        return $this->price === null ? null : 'Rp '.number_format((float) $this->price, 0, ',', '.');
    }
}
