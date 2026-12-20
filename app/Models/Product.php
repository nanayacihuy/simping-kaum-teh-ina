<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $guarded = [];

    protected $casts = ['price' => 'decimal:2', 'is_active' => 'boolean'];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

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
