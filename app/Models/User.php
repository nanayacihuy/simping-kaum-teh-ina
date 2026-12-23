<?php

namespace App\Models;

use App\Models\Concerns\HasEncryptedRouteKey;
use Illuminate\Foundation\Auth\User as Authenticatable;

/** Tabel users: akun Admin dan Editor. */
class User extends Authenticatable
{
    use HasEncryptedRouteKey;

    protected $guarded = [];

    // Disembunyikan saat data user diubah ke array/JSON
    protected $hidden = ['password', 'remember_token'];

    // "hashed" membuat password otomatis di-hash saat disimpan
    protected function casts(): array
    {
        return ['email_verified_at' => 'datetime', 'password' => 'hashed'];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
