# SIMPING KAUM TEH INA
## Website Company Profile, Katalog Produk, dan Sistem Manajemen Pemesanan

![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white)
![Database](https://img.shields.io/badge/Database-MySQL-4479A1?logo=mysql&logoColor=white)
![Architecture](https://img.shields.io/badge/Architecture-MVC-blue)

---

# 1. Tentang Project

**Simping Kaum Teh Ina** merupakan aplikasi website berbasis Laravel yang dikembangkan untuk memperkenalkan, mempromosikan, dan membantu pengelolaan usaha kuliner tradisional Simping Kaum Teh Ina yang berlokasi di Kampung Kaum, Cipaisan, Purwakarta, Jawa Barat.

Website ini tidak hanya berfungsi sebagai company profile, tetapi juga sebagai katalog produk dan sistem manajemen pemesanan. Pengunjung dapat mengenal usaha, melihat produk, membaca artikel, melihat dokumentasi, serta menghubungi pengelola (review dan kerja sama) atau memesan melalui WhatsApp. Pesanan WhatsApp dicatat manual oleh Admin pada dashboard.

Di sisi pengelolaan, website menyediakan dashboard dengan dua jenis akun, yaitu Admin dan Editor. Dashboard digunakan untuk mengelola konten, produk, galeri, pesan pengunjung, pemesanan, serta laporan penjualan sesuai hak akses masing-masing.

## 1.1 Tujuan Pengembangan

1. Memperkenalkan usaha Simping Kaum Teh Ina kepada masyarakat melalui media digital.
2. Menyediakan informasi profil, sejarah, produk, dan lokasi usaha dalam satu website.
3. Memudahkan calon pelanggan melihat pilihan produk dan informasi harga.
4. Menyediakan jalur pemesanan melalui WhatsApp tanpa mengharuskan pelanggan membuat akun.
5. Membantu pengelola mencatat dan memantau pesanan online maupun offline.
6. Memisahkan kewenangan pengelolaan website antara Admin dan Editor.
7. Membantu pencatatan transaksi dan penyusunan laporan penjualan.

## 1.2 Jenis Pengguna

| Pengguna | Keterangan |
|---|---|
| Pengunjung | Mengakses halaman publik, melihat produk, serta mengirim review atau ajakan kerja sama. |
| Admin | Memiliki akses pengelolaan utama, termasuk transaksi, laporan, pengaturan, profil, dan pengguna. |
| Editor | Mengelola konten website dan melihat pesan pengunjung sesuai batas kewenangannya. |

# 2. Teknologi dan Spesifikasi Project

Berikut teknologi utama yang digunakan berdasarkan konfigurasi project.

| Teknologi | Versi / Spesifikasi | Fungsi |
|---|---|---|
| PHP | ^8.3 | Bahasa pemrograman backend. |
| Laravel Framework | ^13.17 | Framework utama aplikasi. |
| MySQL | MySQL 8.x direkomendasikan | Database relasional. |
| Blade | Laravel Blade | Template engine untuk tampilan. |
| HTML5 | Standar HTML5 | Struktur halaman website. |
| CSS | CSS | Styling dan tata letak antarmuka. |
| JavaScript | JavaScript | Interaksi pada halaman. |
| Composer | Sesuai kebutuhan Laravel 13 | Dependency manager PHP. |
| PHPUnit | ^12.5.12 | Dependency pengujian. |
| Faker | ^1.23 | Pembuatan data dummy untuk testing. |
| Mockery | ^1.6 | Mocking pada pengujian. |
| ZIP Extension | PHP extension zip | Membuat file Excel melalui XlsxWriter. |
| Laragon | Lingkungan pengembangan lokal | Menjalankan PHP, MySQL, dan server lokal. |

**Catatan versi:**
- Persyaratan PHP project tercantum sebagai `^8.3` di composer.json.
- Persyaratan framework tercantum sebagai `^13.17`.
- Versi dependency yang benar-benar terpasang dapat diperiksa melalui composer.lock.
- Project tidak mencantumkan Laravel Excel sebagai dependency. Ekspor spreadsheet menggunakan implementasi XlsxWriter internal.
- Versi MySQL 8.x merupakan rekomendasi lingkungan pengembangan, bukan batas versi yang dinyatakan oleh composer.json.

# 3. Arsitektur Aplikasi

Project menggunakan pola arsitektur **MVC (Model-View-Controller)** yang disediakan Laravel.

MVC memisahkan tanggung jawab pengolahan data, tampilan, dan alur permintaan pengguna.

## 3.1 Model

Model berada di:

```
app/Models/
```

Model berfungsi sebagai representasi tabel database dan tempat mendefinisikan relasi antardata.

Model yang digunakan:

| Model | Tabel | Tanggung Jawab |
|---|---|---|
| User | users | Data akun dan role pengguna. |
| Product | products | Data produk simping. |
| Category | categories | Kategori artikel. |
| Post | posts | Artikel website. |
| Gallery | galleries | Dokumentasi galeri. |
| Message | messages | Review dan pesan pengunjung. |
| CompanyProfile | company_profiles | Sejarah, tujuan, visi, dan misi. |
| Setting | settings | Informasi perusahaan dan kontak. |
| Order | orders | Data utama transaksi. |
| OrderItem | order_items | Detail produk dalam transaksi. |

## 3.2 View

View berada di:

```
resources/views/
```

View menggunakan Blade Template untuk menampilkan informasi dari controller.

View dibagi menjadi:
- `public/`: halaman yang dapat diakses pengunjung.
- `admin/`: halaman dashboard pengelola.
- `auth/`: halaman autentikasi.
- `layouts/`: layout utama halaman publik dan dashboard.
- `partials/`: komponen tampilan yang digunakan kembali.

## 3.3 Controller

Controller berada di:

```
app/Http/Controllers/
```

Controller menerima request, melakukan validasi, memanggil model atau service, kemudian mengembalikan response atau view.

Controller dibagi menjadi beberapa kelompok:
- Controller halaman publik.
- Controller autentikasi.
- Controller dashboard Admin.
- Controller pesan pengunjung.
- Controller media atau gambar.

## 3.4 Service Layer

Project juga menggunakan service untuk memisahkan proses bisnis yang lebih kompleks dari controller.

Lokasi:

```
app/Services/
```

Service utama:

- `OrderService.php`: mengatur proses pembuatan transaksi, pengambilan harga produk dari database, perhitungan subtotal dan total, serta penyimpanan detail pesanan.
- `XlsxWriter.php`: membuat file spreadsheet berformat XLSX tanpa menggunakan package Laravel Excel.

Penggunaan service membuat logika pemesanan dapat dipakai bersama oleh transaksi online dan offline.

## 3.5 Middleware

Middleware berfungsi sebagai lapisan pemeriksaan sebelum request diteruskan ke controller.

Middleware utama:

```
app/Http/Middleware/CheckRole.php
```

Middleware ini memeriksa apakah pengguna sudah login dan apakah role pengguna termasuk role yang diizinkan untuk mengakses route.

## 3.6 Alur Kerja Request

Alur umum aplikasi:

```
Pengguna membuka halaman
          |
          v
       Routes
   routes/web.php
          |
          v
 Middleware (jika diperlukan)
          |
          v
      Controller
          |
          v
 Model / Service
          |
          v
       Database
          |
          v
 Controller menerima hasil
          |
          v
     Blade View / Response
          |
          v
 Pengguna menerima halaman
```

# 4. Struktur Folder dan File

Struktur berikut disesuaikan dengan source code project.

```
simping-kaumV.6/
│
├── app/
│   ├── Console/
│   │   └── Commands/
│   │       └── CheckUserRoles.php
│   │
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   │   ├── CategoryController.php
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── GalleryController.php
│   │   │   │   ├── OrderController.php
│   │   │   │   ├── PostController.php
│   │   │   │   ├── ProductController.php
│   │   │   │   ├── ProfileController.php
│   │   │   │   ├── ReportController.php
│   │   │   │   ├── ReviewController.php
│   │   │   │   ├── SettingController.php
│   │   │   │   └── UserController.php
│   │   │   │
│   │   │   ├── Auth/
│   │   │   │   └── LoginController.php
│   │   │   │
│   │   │   ├── Concerns/
│   │   │   │   └── ManagesImages.php
│   │   │   │
│   │   │   ├── Controller.php
│   │   │   ├── MediaController.php
│   │   │   ├── MessageController.php
│   │   │   └── PageController.php
│   │   │
│   │   └── Middleware/
│   │       └── CheckRole.php
│   │
│   ├── Models/
│   │   ├── User.php
│   │   ├── Product.php
│   │   ├── Category.php
│   │   ├── Post.php
│   │   ├── Gallery.php
│   │   ├── Message.php
│   │   ├── CompanyProfile.php
│   │   ├── Setting.php
│   │   ├── Order.php
│   │   └── OrderItem.php
│   │
│   ├── Providers/
│   │   └── AppServiceProvider.php
│   │
│   ├── Services/
│   │   ├── OrderService.php
│   │   └── XlsxWriter.php
│   │
│   └── Support/
│       └── helpers.php
│
├── bootstrap/
│   ├── app.php
│   └── providers.php
│
├── config/
│   ├── app.php
│   ├── auth.php
│   ├── database.php
│   ├── filesystems.php
│   └── site.php
│
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
│       ├── DatabaseSeeder.php
│       ├── UserSeeder.php
│       ├── ProductSeeder.php
│       └── ContentSeeder.php
│
├── public/
│   ├── images/
│   │   ├── logosimping.png
│   │   └── placeholder.svg
│   ├── index.php
│   └── .htaccess
│
├── resources/
│   └── views/
│       ├── admin/
│       ├── auth/
│       ├── layouts/
│       ├── partials/
│       └── public/
│
├── routes/
│   ├── web.php
│   └── console.php
│
├── storage/
├── tests/
├── artisan
├── composer.json
├── composer.lock
├── .env.example
└── README.md
```

## 4.1 Penjelasan File Penting

| File | Kegunaan |
|---|---|
| routes/web.php | Seluruh route halaman publik, login, dashboard, dan transaksi. |
| bootstrap/app.php | Konfigurasi bootstrap aplikasi dan alias middleware. |
| config/site.php | Data cadangan alamat, nomor telepon, WhatsApp, Instagram, dan Maps. |
| app/Support/helpers.php | Fungsi helper yang dimuat melalui Composer autoload. |
| app/Services/OrderService.php | Logika inti pembuatan pesanan. |
| app/Services/XlsxWriter.php | Generator file XLSX. |
| app/Http/Controllers/Concerns/ManagesImages.php | Logika pengelolaan gambar yang digunakan controller. |
| app/Http/Controllers/MediaController.php | Menyediakan file media melalui route cadangan. |
| database/seeders/DatabaseSeeder.php | Mengatur urutan seeding data awal. |

# 5. Fitur Halaman Publik

Halaman publik tidak mewajibkan pengunjung melakukan login.

Route publik dikelola oleh PageController dan MessageController.

| Halaman | URL | Fungsi |
|---|---|---|
| Beranda | / | Pengenalan usaha dan informasi utama. |
| Katalog | /katalog | Menampilkan produk simping. |
| Profil | /profil | Menampilkan sejarah, tujuan, visi, dan misi. |
| Artikel | /artikel | Menampilkan artikel usaha. |
| Detail Artikel | /artikel/{slug} | Menampilkan isi artikel berdasarkan slug. |
| Galeri | /galeri | Menampilkan dokumentasi foto. |
| Kontak | /kontak | Menampilkan informasi kontak dan formulir. |
| Media Sosial | /media-sosial | Menampilkan tautan media sosial. |

Fitur formulir publik:
- Mengirim review atau pesan.
- Melihat informasi alamat dan kontak usaha.
- Mengakses tautan WhatsApp dan media sosial.

# 6. Sistem Autentikasi dan Hak Akses

Autentikasi menggunakan mekanisme autentikasi bawaan Laravel dengan model User.

File utama:

```
app/Models/User.php
app/Http/Controllers/Auth/LoginController.php
app/Http/Middleware/CheckRole.php
```

## 6.1 Role Pengguna

Kolom role pada tabel users memiliki dua nilai utama:

- `admin`
- `editor`

## 6.2 Hak Akses Admin

Admin mempunyai akses penuh terhadap pengelolaan aplikasi.

Fitur Admin:
1. Dashboard.
2. Manajemen katalog produk.
3. Manajemen artikel.
4. Manajemen kategori.
5. Manajemen galeri.
6. Melihat dan menghapus review atau pesan.
7. Melihat dan mengubah profil perusahaan.
8. Mengelola pengaturan website.
9. Mengelola pemesanan online dan offline.
10. Menambahkan pesanan offline dan pesanan online (WhatsApp) secara manual.
11. Mengubah status transaksi.
12. Mengubah status pembayaran.
13. Melihat laporan penjualan.
14. Mengekspor laporan ke Excel.
15. Mengelola akun pengguna.

## 6.3 Hak Akses Editor

Editor mempunyai akses untuk mengelola konten website, tetapi tidak memiliki akses ke fitur administratif yang bersifat khusus.

Fitur Editor:
1. Dashboard.
2. Manajemen katalog produk.
3. Manajemen artikel.
4. Manajemen kategori.
5. Manajemen galeri.
6. Melihat review atau pesan.
7. Menandai pesan sebagai sudah dibaca.
8. Melihat profil perusahaan tanpa mengubahnya.

Editor tidak diperbolehkan mengakses:
- Pengaturan website.
- Manajemen pengguna.
- Pengubahan profil perusahaan.
- Penghapusan pesan.
- Manajemen transaksi.
- Laporan penjualan.

## 6.4 Implementasi Role Middleware

Alias middleware `role` didaftarkan di:

```
bootstrap/app.php
```

Contoh penerapan:

```php
Route::middleware(['auth', 'role:admin,editor'])
    ->prefix('admin')
    ->group(function () {
        // Route yang dapat diakses Admin dan Editor.
    });
```

Route khusus Admin:

```php
Route::middleware('role:admin')->group(function () {
    // Route khusus Admin.
});
```

CheckRole.php akan mengembalikan HTTP 403 jika pengguna tidak memiliki role yang diizinkan.

**Penting:** Jangan hanya menyembunyikan tombol atau menu pada Blade. Pemeriksaan izin wajib tetap dilakukan pada route atau backend.

# 7. Sistem Pemesanan

Sistem pemesanan merupakan salah satu fitur inti aplikasi.

Aplikasi menyediakan dua jenis sumber transaksi. Keduanya disimpan pada tabel yang sama (`orders` dan `order_items`) dan dibedakan oleh kolom `source`:

- Offline (`source = offline`): pembelian langsung yang dicatat Admin.
- Online (`source = online`): pesanan pembeli yang masuk melalui WhatsApp, diinput manual oleh Admin.

Pengunjung tidak lagi memesan lewat formulir website. Halaman Kontak hanya berisi formulir Review dan Kerja Sama (pilihan perihal: Review atau Kerja sama).

Keduanya menggunakan OrderService agar proses penyimpanan dan perhitungan transaksi konsisten.

## 7.1 Alur Pesanan Online (WhatsApp)

Alur:
1. Admin login dan membuka menu Pemesanan.
2. Admin memilih tombol **Tambah Pesanan Online**.
3. Admin mengisi data dari percakapan WhatsApp: nama pelanggan, nomor WhatsApp, dan alamat pengiriman/pengambilan (wajib).
4. Admin memilih produk serta jumlah.
5. Sistem mengambil harga dari database, lalu menghitung subtotal dan total.
6. Admin mengisi tanggal, status pesanan, status pembayaran, dan metode pembayaran.
7. Sistem menyimpan transaksi dengan sumber `online`.

Route:

```php
GET  /admin/pemesanan/tambah-online   (admin.orders.create.online)
POST /admin/pemesanan/online          (admin.orders.store.online)
```

## 7.2 Alur Pesanan Offline

Pesanan offline digunakan untuk mencatat pembelian langsung di tempat usaha.

Alur:
1. Admin login dan membuka menu Pemesanan.
2. Admin memilih tombol **Tambah Pesanan Offline**.
3. Admin mengisi data pelanggan (opsional; nama kosong menjadi "Pelanggan Offline").
4. Admin memilih produk serta jumlah.
5. Sistem mengambil harga produk dari database dan menghitung subtotal dan total.
6. Admin mengisi status dan pembayaran sesuai transaksi.
7. Sistem menyimpan transaksi dengan sumber `offline`.

Route:

```php
GET  /admin/pemesanan/tambah-offline  (admin.orders.create.offline)
POST /admin/pemesanan/offline         (admin.orders.store.offline)
```

Controller dan view (dipakai bersama oleh form online dan offline):

```
app/Http/Controllers/Admin/OrderController.php
resources/views/admin/orders/create.blade.php
```

Pada form, Nama Pelanggan dan Nomor WhatsApp berada sejajar dalam satu baris pada layar laptop/tablet dan bertumpuk pada layar HP.

## 7.3 Struktur Transaksi

Tabel orders menyimpan informasi utama transaksi.

Tabel order_items menyimpan produk yang dibeli dalam transaksi.

Satu pesanan dapat mempunyai banyak detail item.

Relasi:

```
orders
  |
  | id
  |
  +------ order_items.order_id
                 |
                 +---- product_id
```

## 7.4 Nomor Pesanan

Nomor pesanan dibuat oleh OrderService menggunakan format:

```
SMP-YYYYMMDD-NNNN
```

Contoh:

```
SMP-20261220-0001
```

Bagian:
- SMP: identitas transaksi Simping.
- YYYYMMDD: tanggal transaksi.
- NNNN: ID transaksi dengan format empat digit.

## 7.5 Status Pesanan

| Nilai Database | Label |
|---|---|
| baru | Baru |
| dikonfirmasi | Dikonfirmasi |
| diproses | Diproses |
| siap | Siap Diambil/Dikirim |
| selesai | Selesai |
| dibatalkan | Dibatalkan |

Status pembayaran:

| Nilai Database | Label |
|---|---|
| belum_dibayar | Belum Dibayar |
| sudah_dibayar | Sudah Dibayar |

Metode pembayaran:

| Nilai Database | Label |
|---|---|
| tunai | Tunai |
| transfer | Transfer Bank |
| qris | QRIS |

## 7.6 Keamanan Perhitungan Harga

Perhitungan transaksi dilakukan di backend melalui OrderService.

Hal yang perlu dipahami developer:
- Browser tidak menjadi sumber kebenaran harga.
- Harga produk dibaca kembali dari tabel products.
- Produk harus aktif dan mempunyai harga.
- Produk yang tidak tersedia atau belum memiliki harga akan ditolak.
- Jumlah harus berupa bilangan bulat positif.
- Item dengan product_id yang sama akan digabungkan.
- Subtotal dihitung dari harga database dikalikan jumlah.
- Total dihitung dari penjumlahan seluruh subtotal.
- Penyimpanan transaksi menggunakan DB::transaction agar penyimpanan data utama dan detail transaksi berlangsung secara konsisten.

Selain product_id, order_items menyimpan salinan nama dan harga produk saat transaksi. Dengan demikian, perubahan harga produk di kemudian hari tidak mengubah riwayat transaksi sebelumnya.

**Jika ingin mengubah logika harga atau perhitungan transaksi, prioritaskan perubahan pada OrderService.php, bukan membuat perhitungan berbeda pada masing-masing controller.**

# 8. Laporan Penjualan

Fitur laporan penjualan berada di:

```
app/Http/Controllers/Admin/ReportController.php
resources/views/admin/reports.blade.php
app/Services/XlsxWriter.php
```

Fitur ini digunakan Admin untuk melihat ringkasan transaksi berdasarkan periode yang dipilih.

Periode laporan:
- Harian.
- Mingguan.
- Bulanan.

## 8.1 Aturan Pendapatan

Tidak semua transaksi otomatis dihitung sebagai pendapatan.

Pesanan yang belum dibayar tidak dihitung sebagai pemasukan. Transaksi (online maupun offline) masuk dalam perhitungan hanya jika memenuhi dua kondisi sekaligus:

```
payment_status = sudah_dibayar
status != dibatalkan
```

Aturan ini diterapkan melalui scope `counted()` pada model Order dan dipakai oleh daftar Pemesanan, Dashboard, serta Laporan Penjualan.

Halaman Pemesanan menampilkan Pemasukan Online, Pemasukan Offline, dan Total Pemasukan secara otomatis (mengikuti filter yang dipilih). Perubahan status pembayaran pada detail pesanan langsung memperbarui total.

## 8.2 Ekspor Excel

Laporan dapat diekspor dalam format .xlsx.

Implementasi menggunakan:

```
app/Services/XlsxWriter.php
```

Class ini menyusun file XLSX melalui struktur XML di dalam arsip ZIP.

Tidak memerlukan package Laravel Excel, tetapi memerlukan ekstensi PHP:

```ini
extension=zip
```

Jika ekspor gagal karena ZipArchive tidak tersedia, periksa konfigurasi php.ini yang digunakan oleh PHP CLI.

# 9. Struktur Database

Database menggunakan MySQL dan dikelola melalui migration Laravel.

Database yang dikonfigurasi pada .env.example:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_simpingtehina
DB_USERNAME=root
DB_PASSWORD=
```

## 9.1 Daftar Tabel

| Tabel | Fungsi |
|---|---|
| users | Menyimpan akun pengguna, password, dan role. |
| password_reset_tokens | Menyimpan token reset password. |
| sessions | Menyimpan sesi login jika session driver menggunakan database. |
| cache | Penyimpanan cache database. |
| cache_locks | Pengelolaan cache lock. |
| jobs | Antrian pekerjaan. |
| job_batches | Informasi batch pekerjaan. |
| failed_jobs | Pekerjaan yang gagal. |
| categories | Kategori artikel. |
| posts | Artikel website. |
| products | Katalog produk. |
| company_profiles | Profil dan informasi perusahaan. |
| galleries | Data galeri. |
| messages | Review dan pesan pengunjung. |
| settings | Informasi kontak dan pengaturan website. |
| orders | Data utama transaksi. |
| order_items | Detail item transaksi. |

## 9.2 Detail Tabel Utama

### users

Kolom penting:
- id
- name
- username
- email
- role
- email_verified_at
- password
- remember_token
- created_at
- updated_at

Role disimpan sebagai string dengan nilai admin atau editor.

### products

Kolom penting:
- id
- name
- badge
- price
- description
- detail
- image_path
- image_alt
- is_active
- sort_order
- timestamps

Harga menggunakan tipe decimal. Nilai harga null berarti harga produk belum diisi.

Produk yang dapat dipesan harus aktif dan mempunyai harga.

### categories

Kolom:
- id
- name
- slug
- description
- timestamps

Slug digunakan sebagai identitas URL kategori.

### posts

Kolom:
- id
- category_id
- author_id
- title
- slug
- excerpt
- body
- image_path
- image_alt
- status
- published_at
- timestamps

Artikel mempunyai relasi dengan kategori dan penulis.

Status artikel yang digunakan:
- draft
- published

### galleries

Kolom:
- id
- title
- caption
- file_path
- alt_text
- is_featured
- timestamps

### messages

Kolom:
- id
- name
- phone
- email
- subject
- message
- is_read
- timestamps

Tabel ini digunakan untuk review dan pesan pengunjung. Tidak terdapat tabel review terpisah pada migration konten.

### company_profiles

Kolom:
- id
- history_title
- history
- purpose
- vision
- mission
- timestamps

### settings

Kolom:
- id
- company_name
- logo_path
- address
- email
- phone
- whatsapp
- instagram
- facebook
- tiktok
- timestamps

### orders

Kolom:
- id
- order_number
- customer_name
- customer_phone
- address
- source
- status
- payment_status
- payment_method
- notes
- total
- ordered_at
- created_by
- timestamps

### order_items

Kolom:
- id
- order_id
- product_id
- product_name
- price
- quantity
- subtotal
- timestamps

## 9.3 Relasi Database

Relasi utama:

| Relasi | Jenis |
|---|---|
| Category ke Post | One to Many |
| User ke Post | One to Many, melalui author_id |
| Order ke OrderItem | One to Many |
| Product ke OrderItem | One to Many |
| User ke Order | One to Many, melalui created_by |

Catatan:
- Satu kategori dapat memiliki banyak artikel.
- Satu artikel mempunyai satu kategori.
- Satu pengguna dapat menjadi penulis banyak artikel.
- Satu transaksi mempunyai banyak item.
- Satu produk dapat muncul dalam banyak detail transaksi.
- Product pada order_items boleh null jika produk terkait dihapus. Salinan nama dan harga transaksi tetap tersedia.
- User yang membuat pesanan juga boleh null apabila akun tersebut dihapus.

# 10. Migration dan Seeder

Migration digunakan untuk membangun struktur tabel database secara terkontrol.

Lokasi:

```
database/migrations/
```

Migration penting:
- `0001_01_01_000000_create_users_table.php`
- `0001_01_01_000001_create_cache_table.php`
- `0001_01_01_000002_create_jobs_table.php`
- `2026_12_18_000001_create_company_content_tables.php`
- `2026_12_19_000001_update_settings_address_from_google_maps.php`
- `2026_12_19_000002_update_settings_official_contacts.php`
- `2026_12_20_000001_create_orders_tables.php`

Seeder berada di:

```
database/seeders/
```

Fungsi seeder:
- UserSeeder: membuat akun awal Admin dan Editor.
- ProductSeeder: mengisi produk awal.
- ContentSeeder: mengisi informasi awal perusahaan, kategori, artikel, dan galeri.
- DatabaseSeeder: menjalankan seluruh seeder utama.

**Perhatian:** ProductSeeder mengisi harga produk dengan null. Harga harus dilengkapi melalui dashboard sebelum produk bisa dipesan.

Jangan menjalankan `php artisan migrate:fresh --seed` pada database produksi karena perintah ini menghapus seluruh tabel dan data terlebih dahulu.

# 11. Konfigurasi Website

Terdapat dua sumber informasi konfigurasi:

1. Database melalui tabel settings.
2. File config/site.php sebagai data cadangan.

Informasi yang disimpan meliputi:
- Nama perusahaan.
- Logo.
- Alamat.
- Nomor telepon.
- WhatsApp.
- Instagram.
- Facebook.
- TikTok.
- Link Google Maps.

Konfigurasi dari database diprioritaskan apabila tersedia. File config/site.php menyediakan nilai cadangan untuk informasi tertentu.

Jika mengubah informasi usaha, periksa apakah perubahan perlu dilakukan melalui dashboard atau konfigurasi cadangan.

# 12. Manajemen Gambar dan File

Gambar dikelola melalui controller dan helper terkait.

File penting:

```
app/Http/Controllers/Concerns/ManagesImages.php
app/Http/Controllers/MediaController.php
config/filesystems.php
```

Aplikasi menggunakan mekanisme Laravel Storage untuk pengelolaan file.

Perintah untuk membuat symbolic link:

```bash
php artisan storage:link
```

Jika gambar tidak tampil:
1. Periksa nilai image_path atau file_path pada database.
2. Pastikan file benar-benar tersimpan di storage.
3. Pastikan symbolic link public/storage tersedia.
4. Periksa permission folder storage.
5. Periksa apakah URL gambar menggunakan disk yang benar.

Route /storage/{path} juga tersedia sebagai mekanisme cadangan apabila symbolic link tidak digunakan.

# 13. Instalasi Project di Lingkungan Lokal

Project dikembangkan untuk dijalankan menggunakan Laragon.

## 13.1 Persyaratan

Sebelum instalasi, siapkan:
- Windows.
- Laragon.
- PHP versi 8.3 atau lebih baru yang memenuhi constraint project.
- Composer.
- MySQL.
- Ekstensi PHP yang diperlukan Laravel.
- Ekstensi PHP zip untuk ekspor Excel.
- Browser.

Periksa versi PHP:

```bash
php -v
```

Periksa Composer:

```bash
composer -V
```

Periksa ekstensi ZIP:

```bash
php -m
```

Pastikan output memuat Zip.

## 13.2 Menempatkan Project

Ekstrak project ke:

```
C:\laragon\www\simping-kaumV.6
```

Buka terminal Laragon:

```bash
cd C:\laragon\www\simping-kaumV.6
```

## 13.3 Install Dependency

Jalankan:

```bash
composer install
```

Perintah ini menginstal seluruh dependency berdasarkan composer.lock.

Jangan menghapus composer.lock tanpa alasan karena file ini menjaga versi dependency tetap konsisten.

## 13.4 Konfigurasi Environment

Salin file:

```bash
copy .env.example .env
```

Sesuaikan konfigurasi:

```env
APP_NAME="Simping Kaum Teh Ina"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_simpingtehina
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan nama database, username, dan password berdasarkan konfigurasi MySQL Laragon.

Jangan menggunakan APP_DEBUG=true pada server produksi.

## 13.5 Generate Application Key

```bash
php artisan key:generate
```

Application key digunakan Laravel untuk kebutuhan enkripsi aplikasi.

## 13.6 Membuat Database

Buka HeidiSQL atau phpMyAdmin melalui Laragon.

Buat database dengan nama:

```
db_simpingtehina
```

Pastikan nama database sesuai dengan konfigurasi .env.

## 13.7 Menjalankan Migration dan Seeder

```bash
php artisan migrate --seed
```

Perintah ini:
1. Membuat struktur tabel.
2. Menjalankan migration.
3. Mengisi data awal melalui DatabaseSeeder.

Jika database sudah berisi data penting, lakukan backup terlebih dahulu sebelum menjalankan perubahan struktur database.

## 13.8 Membuat Storage Link

```bash
php artisan storage:link
```

## 13.9 Membersihkan Cache

```bash
php artisan optimize:clear
```

## 13.10 Menjalankan Server

```bash
php artisan serve
```

Buka:

```
http://127.0.0.1:8000
```

Halaman login:

```
http://127.0.0.1:8000/login
```

Dashboard:

```
http://127.0.0.1:8000/admin
```

# 14. Perintah Artisan yang Sering Digunakan

| Perintah | Fungsi |
|---|---|
| php artisan serve | Menjalankan server lokal. |
| php artisan migrate | Menjalankan migration baru. |
| php artisan migrate:status | Memeriksa status migration. |
| php artisan migrate --seed | Migration dan seeding. |
| php artisan db:seed | Menjalankan seeder. |
| php artisan optimize:clear | Membersihkan cache aplikasi. |
| php artisan route:list | Menampilkan seluruh route. |
| php artisan storage:link | Membuat symbolic link storage. |
| php artisan make:controller NamaController | Membuat controller. |
| php artisan make:model NamaModel -m | Membuat model beserta migration. |
| php artisan make:migration nama_migration | Membuat migration. |
| php artisan make:middleware NamaMiddleware | Membuat middleware. |
| php artisan test | Menjalankan pengujian. |
| php artisan users:check-roles | Memeriksa role akun bawaan. |
| php artisan users:check-roles --fix | Memperbaiki role akun bawaan yang tertukar. |

# 15. Troubleshooting

## 15.1 Database Connection Error

Penyebab umum:
- MySQL belum berjalan.
- Nama database salah.
- Username atau password tidak sesuai.
- Port MySQL berbeda.

Solusi:
1. Jalankan MySQL melalui Laragon.
2. Periksa konfigurasi DB di .env.
3. Pastikan database sudah dibuat.
4. Jalankan `php artisan optimize:clear`.

## 15.2 APP_KEY Missing

Jalankan:

```bash
php artisan key:generate
```

## 15.3 Vendor Autoload Missing

Jika muncul error vendor/autoload.php tidak ditemukan:

```bash
composer install
```

## 15.4 Gambar Tidak Tampil

Periksa:

```bash
php artisan storage:link
php artisan optimize:clear
```

Pastikan file gambar tersedia dan path database sesuai.

## 15.5 Role Admin dan Editor Tertukar

Periksa:

```bash
php artisan users:check-roles
```

Jika akun bawaan tertukar:

```bash
php artisan users:check-roles --fix
```

Perintah ini hanya memperbaiki akun bawaan yang dikenali berdasarkan username di CheckUserRoles.php. Akun lain harus diperbaiki melalui pengelolaan pengguna.

## 15.6 Ekspor Excel Gagal

Periksa apakah ekstensi ZIP aktif:

```bash
php -m
```

Jika belum aktif, buka php.ini yang digunakan PHP CLI dan aktifkan:

```ini
extension=zip
```

Restart terminal Laragon setelah perubahan.

# 16. Panduan Pengembangan untuk Developer Berikutnya

Bagian ini penting agar pengembangan lanjutan tidak merusak fitur yang sudah berjalan.

## 16.1 Sebelum Mengubah Source Code

1. Baca README ini terlebih dahulu.
2. Periksa composer.json dan composer.lock.
3. Periksa routes/web.php untuk mengetahui alur route.
4. Periksa controller yang berkaitan dengan fitur.
5. Periksa model dan relasi database.
6. Periksa migration sebelum mengubah struktur tabel.
7. Periksa middleware dan hak akses.
8. Backup database sebelum melakukan perubahan berisiko.

## 16.2 Jika Ingin Menambahkan Fitur Baru

Gunakan pola berikut:

1. Tentukan kebutuhan fitur.
2. Tentukan apakah fitur memerlukan tabel baru.
3. Buat migration jika dibutuhkan.
4. Buat atau sesuaikan model.
5. Buat controller.
6. Pisahkan logika bisnis kompleks ke service.
7. Tambahkan route.
8. Tambahkan validasi input.
9. Tambahkan pemeriksaan role jika diperlukan.
10. Buat atau perbarui Blade view.
11. Uji fitur pada browser.
12. Uji kembali fitur yang berhubungan.

## 16.3 Jika Mengubah Sistem Pemesanan

Perhatikan file:

```
app/Services/OrderService.php
app/Models/Order.php
app/Models/OrderItem.php
app/Http/Controllers/Admin/OrderController.php
app/Http/Controllers/Admin/ReportController.php
```

Jangan membuat mekanisme perhitungan total yang berbeda antara online dan offline.

Pastikan:
- Harga tetap diambil dari database.
- Subtotal dan total dihitung di server.
- Relasi order dan order_items tetap benar.
- Nomor pesanan tetap unik.
- Riwayat harga transaksi tidak berubah.
- Aturan pendapatan laporan tetap konsisten.

## 16.4 Jika Mengubah Hak Akses

Periksa:
- routes/web.php.
- app/Http/Middleware/CheckRole.php.
- app/Models/User.php.
- app/Http/Controllers/Admin/UserController.php.
- bootstrap/app.php.

Uji akses menggunakan akun Admin dan Editor secara terpisah.

## 16.5 Jika Mengubah Database

- Buat migration baru untuk perubahan struktur.
- Hindari mengubah migration lama yang sudah dijalankan di lingkungan lain tanpa rencana migrasi yang jelas.
- Jangan menghapus tabel transaksi tanpa mempertimbangkan riwayat penjualan.
- Perhatikan foreign key dan aturan penghapusan data.
- Backup database sebelum migrasi yang berisiko.

## 16.6 Jika Mengubah Tampilan

Periksa layout utama terlebih dahulu:

```
resources/views/layouts/public.blade.php
resources/views/layouts/admin.blade.php
```

Kemudian periksa partial yang digunakan bersama agar perubahan tidak menimbulkan masalah di halaman lain.

# 17. Keamanan dan Pemeliharaan

Beberapa hal yang harus dijaga:

1. Jangan membagikan file .env.
2. Jangan mengunggah password akun atau application key ke repository publik.
3. Gunakan password kuat untuk akun pengelola.
4. Jangan menonaktifkan middleware autentikasi dan role tanpa alasan.
5. Validasi seluruh input dari pengguna.
6. Jangan mempercayai harga atau total yang dikirim dari browser.
7. Jangan mengaktifkan debug pada server produksi.
8. Lakukan backup database secara rutin.
9. Simpan file upload pada lokasi penyimpanan yang sesuai.
10. Periksa log aplikasi jika terjadi error.

Untuk lingkungan produksi, gunakan:

```env
APP_ENV=production
APP_DEBUG=false
```

Setelah perubahan konfigurasi produksi, jalankan optimasi cache sesuai prosedur deployment.

# 18. Informasi Project

| Informasi | Detail |
|---|---|
| Nama Project | Simping Kaum Teh Ina |
| Nama Direktori | simping-kaumV.6 |
| Jenis Aplikasi | Company Profile, Katalog Produk, dan Manajemen Pemesanan |
| Framework | Laravel 13 |
| PHP | 8.3 atau lebih baru sesuai constraint |
| Database | MySQL |
| Template Engine | Blade |
| Arsitektur | MVC dengan Service Layer |
| Sistem Autentikasi | Laravel Authentication |
| Hak Akses | Admin dan Editor |
| Pengelolaan Transaksi | Online dan Offline |
| Ekspor Laporan | XLSX melalui XlsxWriter |
| Lingkungan Pengembangan | Laragon |
| Lokasi Usaha | Kampung Kaum, Cipaisan, Purwakarta |

# 19. Penutup

Simping Kaum Teh Ina dikembangkan sebagai media digital untuk memperkenalkan usaha kuliner tradisional sekaligus membantu proses pengelolaan bisnis.

Project ini menggabungkan website informasi publik, katalog produk, sistem pemesanan, dashboard pengelola, dan laporan penjualan dalam satu aplikasi.

Developer berikutnya diharapkan memahami struktur MVC, relasi database, service layer, sistem autentikasi, dan pembagian role sebelum melakukan perubahan source code.

Setiap pengembangan harus mempertahankan konsistensi data, keamanan akses, dan kestabilan fitur yang telah tersedia.

---

**Dokumentasi Project: Simping Kaum Teh Ina**  
**Framework: Laravel 13 | PHP 8.3 | MySQL**
## Catatan Tambahan

- Galeri menerima foto (maks. 5 MB) dan video MP4/WEBM (maks. 20 MB). Atur `upload_max_filesize=20M` dan `post_max_size=25M` di php.ini.
- Kata sandi minimal 8 karakter, wajib ada huruf kapital, angka, dan simbol.
- ID pada URL admin dienkripsi dengan APP_KEY.
- Setelah update, jalankan `php artisan db:seed --class=UserSeeder` (kata sandi bawaan kini diawali huruf kapital).
