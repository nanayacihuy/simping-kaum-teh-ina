<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Post;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        Setting::firstOrCreate([], [
            'company_name' => 'Simping Kaum Teh Ina',
            'address' => 'Jalan Kusuma Atmaja No.21, Cipaisan, Kec. Purwakarta, Kabupaten Purwakarta, Jawa Barat 41113',
            'phone' => config('site.phone'),
            'whatsapp' => config('site.whatsapp'),
            'instagram' => config('site.instagram'),
        ]);

        CompanyProfile::firstOrCreate([], [
            'history_title' => 'Kisah Singkat Warisan Lima Generasi',
            'history' => 'Di Kampung Kaum, Cipaisan, simping dibuat dengan kesabaran dan keterampilan yang diwariskan di dalam keluarga. Sejak 1903, resep dan cara pembuatannya terus dirawat agar kerenyahan serta rasa khasnya tetap dikenal dari generasi ke generasi. Adonan pilihan dipanggang menggunakan cetakan tanah liat tradisional tanpa minyak.',
            'purpose' => 'Menjaga dan memperkenalkan simping khas Purwakarta serta mendukung perajin lokal melalui produk yang bermutu dan pelayanan hangat.',
            'vision' => 'Menjadi usaha simping tradisional Purwakarta yang dikenal lintas generasi dengan tetap menjaga warisan rasa dan proses pembuatannya.',
            'mission' => "Menjaga resep keluarga dan mutu bahan.\nMempertahankan proses pemanggangan tradisional.\nMenghadirkan pilihan rasa untuk keluarga.\nTumbuh bersama perajin lokal.",
        ]);

        $cats = [];
        foreach (['Cerita', 'Proses', 'Produk'] as $name) {
            $cats[$name] = Category::firstOrCreate(['slug' => str($name)->slug()], ['name' => $name, 'description' => 'Artikel kategori '.$name]);
        }

        $author = User::where('role', 'editor')->first();
        $articles = [
            ['Simping, Warisan Kuliner dari Kampung Kaum', 'Cerita', 'Mengenal simping khas Kampung Kaum, Cipaisan, Purwakarta, yang dibuat sejak 1903.', "Simping khas Kampung Kaum, Cipaisan, Purwakarta, dibuat sejak 1903 dan diwariskan dari generasi ke generasi.\n\nResep dan cara pembuatannya terus dirawat agar kerenyahan dan rasa khasnya tetap terjaga."],
            ['Dipanggang Tanpa Minyak dengan Cetakan Tanah Liat', 'Proses', 'Proses pemanggangan tradisional yang membuat simping renyah tanpa digoreng.', "Adonan pilihan dipanggang menggunakan cetakan tanah liat tradisional tanpa minyak.\n\nProses ini dikerjakan dengan teliti oleh para perajin lokal."],
            ['Pilihan Varian Simping Kaum', 'Produk', 'Kencur, pandan, keju, cokelat, dan varian rasa lainnya.', "Simping Kaum Teh Ina tersedia dalam beberapa pilihan rasa, di antaranya kencur original, pandan, keju, cokelat, bawang, cabai, stroberi, dan nangka.\n\nLihat halaman Katalog untuk daftar lengkap."],
        ];
        foreach ($articles as $i => [$title, $cat, $excerpt, $body]) {
            Post::firstOrCreate(['slug' => str($title)->slug()], [
                'category_id' => $cats[$cat]->id, 'author_id' => $author?->id, 'title' => $title,
                'excerpt' => $excerpt, 'body' => $body, 'image_alt' => $title,
                'status' => 'published', 'published_at' => now()->subDays($i + 1),
            ]);
        }

        if (Gallery::count() === 0) {
            foreach (['Sajian Simping', 'Dapur Tradisi', 'Hasil Panggang', 'Pilihan Rasa'] as $title) {
                Gallery::create(['title' => $title, 'caption' => 'Foto dapat diganti lewat dashboard.', 'alt_text' => $title, 'is_featured' => true]);
            }
        }
    }
}
