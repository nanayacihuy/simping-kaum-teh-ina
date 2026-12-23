<?php

namespace App\Models;

use App\Models\Concerns\HasEncryptedRouteKey;
use Illuminate\Database\Eloquent\Model;

/** Tabel posts: artikel. */
class Post extends Model
{
    use HasEncryptedRouteKey;

    protected $guarded = [];

    protected $casts = ['published_at' => 'datetime'];

    // Relasi: artikel milik satu kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relasi: penulis artikel (kolom author_id)
    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    // Scope: dipanggil dengan Post::published()
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    // Accessor: dipanggil dengan $post->image_url
    public function getImageUrlAttribute(): string
    {
        return media_url($this->image_path);
    }
}
