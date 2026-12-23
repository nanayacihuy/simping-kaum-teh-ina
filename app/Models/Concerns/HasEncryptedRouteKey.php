<?php

namespace App\Models\Concerns;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;

/** ID di URL dienkripsi supaya tidak bisa ditebak. */
trait HasEncryptedRouteKey
{
    // Dipakai saat membuat URL: route('...', $model)
    public function getRouteKey(): string
    {
        return Crypt::encryptString((string) $this->getKey());
    }

    // Dipakai saat membaca URL. ID palsu atau angka biasa = 404.
    public function resolveRouteBinding($value, $field = null)
    {
        try {
            $id = Crypt::decryptString($value);
        } catch (DecryptException) {
            abort(404);
        }

        return $this->where($this->getKeyName(), $id)->first();
    }
}
