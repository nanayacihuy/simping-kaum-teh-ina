<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\OnlineOrderController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// ---------- Publik ----------
Route::get('/', [PageController::class, 'home'])->name('beranda');
Route::get('/katalog', [PageController::class, 'catalog'])->name('katalog');
Route::get('/profil', [PageController::class, 'profile'])->name('profil');
Route::get('/artikel', [PageController::class, 'articles'])->name('artikel.index');
Route::get('/artikel/{slug}', [PageController::class, 'article'])->name('artikel.show');
Route::get('/galeri', [PageController::class, 'gallery'])->name('galeri');
Route::get('/kontak', [PageController::class, 'contact'])->name('kontak');
Route::get('/media-sosial', [PageController::class, 'social'])->name('media-sosial');
Route::post('/kirim-pesan', [MessageController::class, 'store'])->middleware('throttle:5,1')->name('pesan.store');
Route::post('/pesan-online', [OnlineOrderController::class, 'store'])->middleware('throttle:5,1')->name('pesanan.store');

// File upload (cadangan bila symlink public/storage belum dibuat; bila symlink ada, route ini tidak terpakai)
Route::get('/storage/{path}', [MediaController::class, 'show'])->where('path', '.*')->name('media');

// ---------- Autentikasi ----------
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:10,1')->name('login.store');
});
Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

// ---------- Dashboard Admin & Editor ----------
// Pembagian hak akses:
//   Admin  : Dashboard, Katalog, Review, Pemesanan, Laporan Penjualan
//   Editor : Dashboard, Katalog, Review, Artikel (+ Kategori), Galeri, Profil Perusahaan, Pengaturan Web, Manajemen User
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin,editor'])->group(function (): void {
    Route::get('/', Admin\DashboardController::class)->name('dashboard');

    // Dipakai bersama Admin & Editor
    Route::resource('katalog', Admin\ProductController::class)->only(['index', 'store', 'update', 'destroy'])->parameters(['katalog' => 'product'])->names('products');
    Route::get('/review', [Admin\ReviewController::class, 'index'])->name('reviews.index');
    Route::patch('/review/{message}/dibaca', [Admin\ReviewController::class, 'markRead'])->name('reviews.read');

    // Khusus Admin
    Route::middleware('role:admin')->group(function (): void {
        Route::delete('/review/{message}', [Admin\ReviewController::class, 'destroy'])->name('reviews.destroy');

        // Pemesanan & Laporan Penjualan
        Route::get('/pemesanan', [Admin\OrderController::class, 'index'])->name('orders.index');
        Route::get('/pemesanan/tambah', [Admin\OrderController::class, 'create'])->name('orders.create');
        Route::post('/pemesanan', [Admin\OrderController::class, 'store'])->name('orders.store');
        Route::get('/pemesanan/{order}', [Admin\OrderController::class, 'show'])->name('orders.show');
        Route::patch('/pemesanan/{order}/status', [Admin\OrderController::class, 'updateStatus'])->name('orders.status');
        Route::patch('/pemesanan/{order}/pembayaran', [Admin\OrderController::class, 'updatePayment'])->name('orders.payment');
        Route::get('/laporan-penjualan', [Admin\ReportController::class, 'index'])->name('reports.sales');
        Route::get('/laporan-penjualan/excel', [Admin\ReportController::class, 'export'])->name('reports.export');
    });

    // Khusus Editor
    Route::middleware('role:editor')->group(function (): void {
        // Artikel + Kategori Artikel (kategori dikelola dari halaman Artikel)
        Route::resource('artikel', Admin\PostController::class)->only(['index', 'store', 'update', 'destroy'])->parameters(['artikel' => 'post'])->names('posts');
        Route::resource('kategori', Admin\CategoryController::class)->only(['index', 'store', 'update', 'destroy'])->parameters(['kategori' => 'category'])->names('categories');

        Route::resource('galeri', Admin\GalleryController::class)->only(['index', 'store', 'update', 'destroy'])->parameters(['galeri' => 'gallery'])->names('galleries');

        Route::get('/profil', [Admin\ProfileController::class, 'show'])->name('profile');
        Route::put('/profil', [Admin\ProfileController::class, 'update'])->name('profile.update');

        Route::get('/pengaturan', [Admin\SettingController::class, 'edit'])->name('settings.edit');
        Route::put('/pengaturan', [Admin\SettingController::class, 'update'])->name('settings.update');

        Route::resource('pengguna', Admin\UserController::class)->only(['index', 'store', 'update', 'destroy'])->parameters(['pengguna' => 'user'])->names('users');
    });
});
