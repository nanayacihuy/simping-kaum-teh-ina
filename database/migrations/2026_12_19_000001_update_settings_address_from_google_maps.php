<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Menyamakan alamat usaha dengan lokasi di Google Maps (https://maps.app.goo.gl/H4W6UMwSWx4FZy1s8).
 * Hanya mengubah baris settings yang alamatnya masih kosong atau masih berisi alamat bawaan seeder lama,
 * sehingga alamat yang sudah diisi manual lewat Pengaturan Website tidak ditimpa. Tidak ada perubahan skema.
 */
return new class extends Migration
{
    private const OLD_SEED = 'Kampung Kaum, Cipaisan, Purwakarta, Jawa Barat';

    private const ADDRESS = 'Jalan Kusuma Atmaja No.21, Cipaisan, Kec. Purwakarta, Kabupaten Purwakarta, Jawa Barat 41113';

    public function up(): void
    {
        DB::table('settings')
            ->where(fn ($q) => $q->whereNull('address')->orWhere('address', '')->orWhere('address', self::OLD_SEED))
            ->update(['address' => self::ADDRESS, 'updated_at' => now()]);
    }

    public function down(): void
    {
        // Data saja; tidak dikembalikan.
    }
};
