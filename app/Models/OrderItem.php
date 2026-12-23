<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Tabel order_items: rincian produk dalam satu pesanan. */
class OrderItem extends Model
{
    protected $guarded = [];

    protected $casts = ['price' => 'decimal:2', 'subtotal' => 'decimal:2', 'quantity' => 'integer'];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
