<?php

namespace App\Models;

use App\Models\Concerns\HasEncryptedRouteKey;
use Illuminate\Database\Eloquent\Model;

/** Tabel galleries: foto galeri. */
class Gallery extends Model
{
    use HasEncryptedRouteKey;

    protected $guarded = [];

    protected $casts = ['is_featured' => 'boolean'];

    // Jenis media dikenali dari ekstensi file (tanpa kolom baru di database)
    public function isVideo(): bool
    {
        return in_array(strtolower(pathinfo((string) $this->file_path, PATHINFO_EXTENSION)), ['mp4', 'webm']);
    }

    public function getImageUrlAttribute(): string
    {
        return media_url($this->file_path);
    }
}
