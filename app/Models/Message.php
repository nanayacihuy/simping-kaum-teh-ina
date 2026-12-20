<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    public const SUBJECT_REVIEW = 'Review';

    public const SUBJECTS = [self::SUBJECT_REVIEW, 'Informasi produk', 'Pemesanan', 'Kerja sama', 'Lainnya'];

    protected $guarded = [];

    protected $casts = ['is_read' => 'boolean'];

    /** Review yang tampil publik (tanpa telepon/email). */
    public function scopeReviews($query)
    {
        return $query->where('subject', self::SUBJECT_REVIEW);
    }
}
