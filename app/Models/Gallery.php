<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $guarded = [];

    protected $casts = ['is_featured' => 'boolean'];

    public function getImageUrlAttribute(): string
    {
        return media_url($this->file_path);
    }
}
