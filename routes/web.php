<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Cara membaca satu baris rute
|--------------------------------------------------------------------------
| Route::get('/katalog', [PageController::class, 'catalog'])->name('katalog');
|
| get      = jenis permintaan (get: membuka halaman, post: menyimpan data,
|            put/patch: mengubah data, delete: menghapus data)
| /katalog = alamat URL
| catalog  = method di PageController yang dijalankan
| name     = nama rute, dipakai di Blade dengan route('katalog')
*/

// ==================== HALAMAN PUBLIK (tanpa login) ====================
Route::get('/', [PageController::class, 'home'])->name('beranda');
Route::get('/katalog', [PageController::class, 'catalog'])->name('katalog');
Route::get('/profil', [PageController::class, 'profile'])->name('profil');
Route::get('/artikel', [PageController::class, 'articles'])->name('artikel.index');
Route::get('/artikel/{slug}', [PageController::class, 'article'])->name('artikel.show');
Route::get('/galeri', [PageController::class, 'gallery'])->name('galeri');
Route::get('/kontak', [PageController::class, 'contact'])->name('kontak');
Route::get('/media-sosial', [PageController::class, 'social'])->name('media-sosial');

// Kirim pesan/review. throttle:5,1 = maksimal 5 kali per menit (mencegah spam).
Route::post('/kirim-pesan', [MessageController::class, 'store'])->middleware('throttle:5,1')->name('pesan.store');

// Menampilkan foto upload jika symlink public/storage belum dibuat.
Route::get('/storage/{path}', [MediaController::class, 'show'])->where('path', '.*')->name('media');

// ==================== LOGIN & LOGOUT ====================
// Middleware "guest": hanya untuk yang BELUM login.
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:10,1')->name('login.store');
});

// Middleware "auth": hanya untuk yang SUDAH login.
Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

// ==================== PANEL ADMIN & EDITOR ====================
// prefix('admin')  : semua URL di dalam grup diawali /admin
// name('admin.')   : semua nama rute di dalam grup diawali admin.
// middleware       : wajib login, dan role harus admin atau editor
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin,editor'])->group(function (): void {

    // ---------- Bisa dibuka Admin DAN Editor ----------

    // Dashboard (controller ini hanya punya satu method, jadi nama method tidak ditulis)
    Route::get('/', DashboardController::class)->name('dashboard');

    // Katalog produk
    Route::get('/katalog', [ProductController::class, 'index'])->name('products.index');
    Route::post('/katalog', [ProductController::class, 'store'])->name('products.store');
    Route::match(['put', 'patch'], '/katalog/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/katalog/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

    // Review
    Route::get('/review', [ReviewController::class, 'index'])->name('reviews.index');
    Route::patch('/review/{message}/dibaca', [ReviewController::class, 'markRead'])->name('reviews.read');

    // ---------- Khusus ADMIN ----------
    Route::middleware('role:admin')->group(function (): void {
        // Hapus review
        Route::delete('/review/{message}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

        // Daftar pesanan
        Route::get('/pemesanan', [OrderController::class, 'index'])->name('orders.index');

        // Form tambah pesanan. Harus ditulis DI ATAS /pemesanan/{order},
        // supaya "tambah-offline" tidak dianggap sebagai ID pesanan.
        Route::get('/pemesanan/tambah-offline', [OrderController::class, 'createOffline'])->name('orders.create.offline');
        Route::get('/pemesanan/tambah-online', [OrderController::class, 'createOnline'])->name('orders.create.online');
        Route::post('/pemesanan/offline', [OrderController::class, 'storeOffline'])->name('orders.store.offline');
        Route::post('/pemesanan/online', [OrderController::class, 'storeOnline'])->name('orders.store.online');

        // Detail pesanan, ubah status, ubah pembayaran
        Route::get('/pemesanan/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::patch('/pemesanan/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
        Route::patch('/pemesanan/{order}/pembayaran', [OrderController::class, 'updatePayment'])->name('orders.payment');

        // Laporan penjualan
        Route::get('/laporan-penjualan', [ReportController::class, 'index'])->name('reports.sales');
        Route::get('/laporan-penjualan/excel', [ReportController::class, 'export'])->name('reports.export');
    });

    // ---------- Khusus EDITOR ----------
    Route::middleware('role:editor')->group(function (): void {
        // Artikel
        Route::get('/artikel', [PostController::class, 'index'])->name('posts.index');
        Route::post('/artikel', [PostController::class, 'store'])->name('posts.store');
        Route::match(['put', 'patch'], '/artikel/{post}', [PostController::class, 'update'])->name('posts.update');
        Route::delete('/artikel/{post}', [PostController::class, 'destroy'])->name('posts.destroy');

        // Kategori artikel (dikelola dari halaman Artikel)
        Route::get('/kategori', [CategoryController::class, 'index'])->name('categories.index');
        Route::post('/kategori', [CategoryController::class, 'store'])->name('categories.store');
        Route::match(['put', 'patch'], '/kategori/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/kategori/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

        // Galeri
        Route::get('/galeri', [GalleryController::class, 'index'])->name('galleries.index');
        Route::post('/galeri', [GalleryController::class, 'store'])->name('galleries.store');
        Route::match(['put', 'patch'], '/galeri/{gallery}', [GalleryController::class, 'update'])->name('galleries.update');
        Route::delete('/galeri/{gallery}', [GalleryController::class, 'destroy'])->name('galleries.destroy');

        // Profil perusahaan
        Route::get('/profil', [ProfileController::class, 'show'])->name('profile');
        Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');

        // Pengaturan website
        Route::get('/pengaturan', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('/pengaturan', [SettingController::class, 'update'])->name('settings.update');

        // Manajemen user
        Route::get('/pengguna', [UserController::class, 'index'])->name('users.index');
        Route::post('/pengguna', [UserController::class, 'store'])->name('users.store');
        Route::match(['put', 'patch'], '/pengguna/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/pengguna/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });
});
