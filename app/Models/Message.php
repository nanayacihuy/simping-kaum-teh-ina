<?php

namespace App\Models;

use App\Models\Concerns\HasEncryptedRouteKey;
use Illuminate\Database\Eloquent\Model;

/** Tabel messages: pesan dan review pengunjung. */
class Message extends Model
{
    use HasEncryptedRouteKey;

    public const SUBJECT_REVIEW = 'Review';

    public const SUBJECT_COOPERATION = 'Kerja sama';

    /** Pilihan perihal di form Kontak. Data lama dengan perihal lain tetap tersimpan & tampil di admin. */
    public const SUBJECTS = [self::SUBJECT_REVIEW, self::SUBJECT_COOPERATION];

    protected $guarded = [];

    protected $casts = ['is_read' => 'boolean'];

    /** Review yang tampil publik (tanpa telepon/email). */
    public function scopeReviews($query)
    {
        return $query->where('subject', self::SUBJECT_REVIEW);
    }
}
