# Simping Kaum Teh Ina — Company Profile & Katalog

Laravel + Blade + Tailwind CSS (CDN) + MySQL. Kuliner warisan panggang tanpa minyak sejak 1903, Kampung Kaum, Cipaisan, Purwakarta.

## Menjalankan di Laragon

1. Ekstrak ZIP ke `C:\laragon\www\simping-baru` (atau folder bebas), lalu buka Terminal Laragon di folder itu.
2. Buat database MySQL kosong bernama `simping_kaum` (HeidiSQL / phpMyAdmin, collation `utf8mb4_unicode_ci`).
3. Jalankan:

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Buka http://127.0.0.1:8000 (atau http://simping-baru.test jika memakai Laragon virtual host).
Jika kredensial MySQL Anda berbeda, ubah `DB_*` di `.env`.

Mengulang dari nol: `php artisan migrate:fresh --seed`.

## Akun login (`/login`)

Pilih role, lalu isi email **atau** username. Form selalu kosong saat dibuka (anti-autofill).

| Role   | Username            | Email                          | Kata sandi                 |
|--------|---------------------|--------------------------------|----------------------------|
| Admin  | adminsimping1903    | adminsimping1903@gmail.com     | adminsimping1903!!         |
| Editor | editorsimping1903   | editorsimping1903@gmail.com    | editorsimpingtehina1903!   |

Kata sandi disimpan ter-hash (`Hash::make`). Segera ganti lewat Editor → Manajemen User.

## Halaman publik

`/` Beranda · `/katalog` · `/profil` · `/artikel` & `/artikel/{slug}` · `/galeri` · `/kontak` · `/media-sosial`

Form Review (Beranda) dan form Pesan (Kontak) sama-sama menyimpan ke tabel `messages` lewat `POST /kirim-pesan`.
Pesan dengan perihal **Review** tampil di section Review Beranda (hanya nama + isi; telepon/email tidak ditampilkan).

## Dashboard (`/admin`)

Login di `/login`, pilih role. Menu sidebar dan hak akses dibedakan per role (akses ke URL menu role lain → 403):

| Menu                          | Admin | Editor |
|-------------------------------|:-----:|:------:|
| Dashboard                     |  ✔   |  ✔    |
| Katalog / Daftar Menu + harga |  ✔   |  ✔    |
| Review (baca, tandai dibaca)  |  ✔   |  ✔    |
| Review — hapus                |  ✔   |  —     |
| Pemesanan                     |  ✔   |  —     |
| Laporan Penjualan             |  ✔   |  —     |
| Artikel + Kategori Artikel    |  —    |  ✔    |
| Galeri                        |  —    |  ✔    |
| Profil Perusahaan (ubah)      |  —    |  ✔    |
| Pengaturan Web                |  —    |  ✔    |
| Manajemen User                |  —    |  ✔    |

Bagian bawah sidebar (Lihat Website, Nama Akun, Keluar) sama untuk kedua role.
Kategori Artikel dikelola dari halaman Artikel (tombol **Kelola Kategori**), dan daftar artikel dapat difilter per kategori.
Kategori yang masih dipakai artikel tidak dapat dihapus. Manajemen User menjaga agar minimal ada satu akun Admin dan satu akun Editor,
serta mencegah Editor menghapus atau mengubah role akunnya sendiri.

## Mengisi harga

Seeder membuat 8 varian (Kencur Original, Pandan, Keju, Cokelat, Bawang, Cabai, Stroberi, Nangka) dengan harga **kosong (NULL)**.
Isi lewat **Katalog → Ubah Menu → Harga (Rp)**. Harga kosong tampil "Hubungi kami untuk harga".

## Logo & foto

Logo: `public/images/logosimping.png` (bisa diganti lewat Pengaturan Website). Foto yang belum diunggah memakai `public/images/placeholder.svg`.
Upload foto (Katalog, Artikel, Galeri, logo) disimpan di `storage/app/public` dan dialamatkan sebagai `/storage/...`.
Jika symbolic link `public/storage` belum ada (mis. setelah ekstrak ZIP di Windows), foto **tetap tampil** karena route
`/storage/{path}` (`MediaController`) melayani file dari storage. Untuk performa terbaik jalankan juga `php artisan storage:link`.

Batas ukuran foto 5 MB, tetapi dibatasi juga oleh `upload_max_filesize` dan `post_max_size` di `php.ini`
(bawaan PHP hanya 2 MB / 8 MB). Naikkan keduanya (mis. 8M / 16M) lalu restart server bila foto kamera HP ditolak.
Path foto di database disimpan relatif (mis. `gallery/abc.jpg`); foto lama otomatis dihapus saat diganti atau dihapus.

Setelah memperbarui kode: `php artisan migrate` (menyamakan alamat dengan Google Maps) dan `php artisan optimize:clear`.

Lokasi usaha mengacu ke Google Maps: https://maps.app.goo.gl/H4W6UMwSWx4FZy1s8 (diatur di `config/site.php`).
Tautan Instagram diisi lewat Editor → Pengaturan Web; tombol Instagram aktif setelah URL diisi.

## Pemesanan, Laporan Penjualan & Role (pembaruan)

Setelah memperbarui kode jalankan: `php artisan migrate` lalu `php artisan optimize:clear`
(migration hanya menambah tabel `orders` dan `order_items`; data lama tidak berubah).

| Fitur | Lokasi | Hak akses |
|-------|--------|-----------|
| Form Pesan Online (harga dari database, total otomatis) | `/kontak` | Publik |
| Pemesanan online + offline, detail, status, pembayaran | Admin → Pemesanan (`/admin/pemesanan`) | Hanya Admin |
| Laporan Penjualan harian/mingguan/bulanan + ekspor Excel (.xlsx) | Admin → Laporan Penjualan | Hanya Admin |

Pendapatan hanya dihitung dari pesanan berstatus **Selesai** dan pembayaran **Sudah Dibayar**.
Harga produk disalin ke setiap item pesanan, sehingga mengubah harga di Katalog tidak mengubah transaksi lama.
Ekspor Excel ditulis tanpa package tambahan (butuh ekstensi PHP `zip`).

Menjalankan pengujian otomatis (hak akses + CRUD kedua role): `php artisan test` (butuh ekstensi PHP `sqlite`, `gd`, `zip`; memakai SQLite in-memory, database Anda tidak tersentuh).

Memeriksa role akun: `php artisan users:check-roles` (hanya membaca). Bila role akun bawaan tertukar, `php artisan users:check-roles --fix`
mengoreksi kolom `role` saja (username, email, dan password tidak diubah).

## Struktur singkat

```
app/Http/Controllers/{PageController, MessageController, Auth/LoginController, Admin/*}  (hak akses: routes/web.php + middleware CheckRole)
app/Models/{User, Product, Post, Category, Gallery, Message, CompanyProfile, Setting}
database/migrations/  database/seeders/{UserSeeder, ProductSeeder, ContentSeeder}
resources/views/{layouts, partials, public, auth, admin}
routes/web.php
```
