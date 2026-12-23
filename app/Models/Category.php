<?php

namespace App\Models;

use App\Models\Concerns\HasEncryptedRouteKey;
use Illuminate\Database\Eloquent\Model;

/** Tabel categories: kategori artikel. */
class Category extends Model
{
    use HasEncryptedRouteKey;

    protected $guarded = [];

    // Relasi: satu kategori punya banyak artikel
    public function posts()
    {
        return $this->hasMany(Post::class);
    }
}
