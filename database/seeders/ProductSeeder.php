<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /** Harga sengaja null: isi sendiri lewat Admin/Editor → Katalog. */
    public function run(): void
    {
        $items = [
            ['Kencur Original', 'Terlaris', 'Rasa rempah kencur khas yang gurih dan beraroma harum autentik.'],
            ['Pandan', 'Alami', 'Aroma pandan yang lembut, ringan, dan harum.'],
            ['Keju', 'Favorit', 'Perpaduan rasa gurih keju dengan kerenyahan simping.'],
            ['Cokelat', 'Manis', 'Rasa manis cokelat yang berpadu dengan kerenyahan simping.'],
            ['Bawang', 'Gurih', 'Cita rasa bawang yang gurih dan khas.'],
            ['Cabai', 'Pedas', 'Sensasi pedas cabai untuk pencinta camilan gurih.'],
            ['Stroberi', 'Manis', 'Rasa stroberi yang manis dan segar.'],
            ['Nangka', 'Harum', 'Aroma dan rasa nangka yang manis dan harum.'],
        ];

        foreach ($items as $i => [$name, $badge, $description]) {
            Product::firstOrCreate(['name' => $name], [
                'badge' => $badge,
                'price' => null,
                'description' => $description,
                'detail' => 'Simping khas Kampung Kaum, Purwakarta, dipanggang tanpa minyak.',
                'image_alt' => 'Simping rasa '.$name,
                'is_active' => true,
                'sort_order' => $i + 1,
            ]);
        }
    }
}
