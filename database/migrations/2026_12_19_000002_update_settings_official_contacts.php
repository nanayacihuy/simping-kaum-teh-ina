<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** Memperbarui kontak resmi (WhatsApp & Instagram) pada baris settings yang sudah ada. Tidak ada perubahan skema. */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('settings')->update([
            'phone' => '0812-8471-6441',
            'whatsapp' => '6281284716441',
            'instagram' => 'https://www.instagram.com/simping.teh.ina/',
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        // Data saja; tidak dikembalikan.
    }
};
