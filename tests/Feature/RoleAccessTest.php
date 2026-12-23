<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Message;
use App\Models\Order;
use App\Models\Post;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Menguji pembagian hak akses Admin/Editor dan seluruh CRUD panel.
 * Jalankan: php artisan test   (atau: vendor/bin/phpunit)
 */
class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function createApplication()
    {
        $app = require __DIR__.'/../../bootstrap/app.php';
        $app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

        return $app;
    }

    private User $admin;

    private User $editor;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        Storage::fake('public');
        $this->admin = User::where('username', 'adminsimping1903')->firstOrFail();
        $this->editor = User::where('username', 'editorsimping1903')->firstOrFail();
    }

    // ---------------------------------------------------------------- Sidebar

    public function test_sidebar_admin_hanya_lima_menu_plus_tiga_menu_bawah(): void
    {
        $html = $this->actingAs($this->admin)->get('/admin')->assertOk()->getContent();

        foreach (['/admin"', '/admin/katalog', '/admin/review', '/admin/pemesanan', '/admin/laporan-penjualan'] as $href) {
            $this->assertStringContainsString('href="'.url(trim($href, '"')).($href === '/admin"' ? '"' : ''), $html, "Admin harus punya menu $href");
        }
        foreach (['/admin/artikel', '/admin/kategori', '/admin/galeri', '/admin/profil', '/admin/pengaturan', '/admin/pengguna'] as $href) {
            $this->assertStringNotContainsString('href="'.url($href).'"', $html, "Admin tidak boleh punya menu $href");
        }
        foreach (['Dashboard', 'Katalog / Daftar Menu', 'Review', 'Pemesanan', 'Laporan Penjualan', 'Lihat Website', 'Keluar', $this->admin->name] as $label) {
            $this->assertStringContainsString($label, $html);
        }
        $this->assertStringNotContainsString('Pesan Pengunjung', $html);
    }

    public function test_sidebar_editor_delapan_menu_plus_tiga_menu_bawah(): void
    {
        $html = $this->actingAs($this->editor)->get('/admin')->assertOk()->getContent();

        foreach (['/admin/katalog', '/admin/review', '/admin/artikel', '/admin/galeri', '/admin/profil', '/admin/pengaturan', '/admin/pengguna'] as $href) {
            $this->assertStringContainsString('href="'.url($href).'"', $html, "Editor harus punya menu $href");
        }
        foreach (['/admin/pemesanan', '/admin/laporan-penjualan', '/admin/kategori'] as $href) {
            $this->assertStringNotContainsString('href="'.url($href).'"', $html, "Editor tidak boleh punya menu $href");
        }
        foreach (['Dashboard', 'Katalog / Daftar Menu', 'Review', 'Artikel', 'Galeri', 'Profil Perusahaan', 'Pengaturan Web', 'Manajemen User', 'Lihat Website', 'Keluar', $this->editor->name] as $label) {
            $this->assertStringContainsString($label, $html);
        }
        $this->assertStringNotContainsString('Pesan Pengunjung', $html);
        $this->assertStringNotContainsString('Kategori Artikel</span>', $html); // kategori tidak lagi menu sendiri
    }

    // ---------------------------------------------------------------- Hak akses

    public function test_tamu_diarahkan_ke_login(): void
    {
        foreach (['/admin', '/admin/katalog', '/admin/artikel', '/admin/pemesanan', '/admin/pengguna'] as $path) {
            $this->get($path)->assertRedirect('/login');
        }
    }

    public function test_admin_ditolak_di_menu_milik_editor(): void
    {
        $this->actingAs($this->admin);
        foreach (['/admin/artikel', '/admin/kategori', '/admin/galeri', '/admin/profil', '/admin/pengaturan', '/admin/pengguna'] as $path) {
            $this->get($path)->assertForbidden();
        }
        $this->post('/admin/artikel', [])->assertForbidden();
        $this->post('/admin/kategori', ['name' => 'X'])->assertForbidden();
        $this->post('/admin/galeri', [])->assertForbidden();
        $this->put('/admin/profil', [])->assertForbidden();
        $this->put('/admin/pengaturan', [])->assertForbidden();
        $this->post('/admin/pengguna', [])->assertForbidden();
        $this->delete('/admin/pengguna/'.$this->editor->id)->assertForbidden();
        $this->assertDatabaseHas('users', ['id' => $this->editor->id]);
    }

    public function test_editor_ditolak_di_menu_milik_admin(): void
    {
        $order = $this->makeOrder();
        $message = Message::create(['name' => 'A', 'subject' => 'Review', 'message' => 'Enak']);
        $this->actingAs($this->editor);

        foreach (['/admin/pemesanan', '/admin/pemesanan/tambah-offline', '/admin/pemesanan/tambah-online', '/admin/pemesanan/'.$order->id, '/admin/laporan-penjualan', '/admin/laporan-penjualan/excel'] as $path) {
            $this->get($path)->assertForbidden();
        }
        $this->post('/admin/pemesanan/offline', [])->assertForbidden();
        $this->post('/admin/pemesanan/online', [])->assertForbidden();
        $this->patch('/admin/pemesanan/'.$order->getRouteKey().'/status', ['status' => 'selesai'])->assertForbidden();
        $this->delete('/admin/review/'.$message->id)->assertForbidden();
        $this->assertDatabaseHas('messages', ['id' => $message->id]);
    }

    // ---------------------------------------------------------------- Dashboard

    public function test_dashboard_sesuai_role_dan_tidak_menautkan_halaman_terlarang(): void
    {
        $adminHtml = $this->actingAs($this->admin)->get('/admin')->assertOk()->assertSee('Pesanan Baru')->assertSee('Pendapatan Bulan Ini')->getContent();
        $this->assertStringNotContainsString(url('/admin/artikel'), $adminHtml);
        $this->assertStringNotContainsString(url('/admin/galeri'), $adminHtml);

        $editorHtml = $this->actingAs($this->editor)->get('/admin')->assertOk()->assertSee('Artikel')->assertSee('Galeri')->assertDontSee('Pesanan Baru')->getContent();
        $this->assertStringNotContainsString(url('/admin/pemesanan'), $editorHtml);
        $this->assertStringNotContainsString(url('/admin/laporan-penjualan'), $editorHtml);
    }

    // ---------------------------------------------------------------- Katalog (kedua role)

    public function test_katalog_crud_untuk_admin_dan_editor(): void
    {
        foreach ([$this->admin, $this->editor] as $i => $user) {
            $this->actingAs($user)->get('/admin/katalog')->assertOk();

            $this->post('/admin/katalog', [
                'name' => "Rasa Uji $i", 'description' => 'Deskripsi', 'price' => 12500, 'is_active' => 1,
                'image' => UploadedFile::fake()->image('p.jpg'),
            ])->assertSessionHasNoErrors()->assertSessionHas('success');
            $product = Product::where('name', "Rasa Uji $i")->firstOrFail();
            $this->assertEquals(12500, (float) $product->price);
            $this->assertNotNull($product->image_path);
            Storage::disk('public')->assertExists($product->image_path);

            $this->put('/admin/katalog/'.$product->id, ['name' => "Rasa Uji $i B", 'description' => 'Baru', 'price' => 15000, 'is_active' => 0])
                ->assertSessionHasNoErrors();
            $this->assertDatabaseHas('products', ['id' => $product->id, 'name' => "Rasa Uji $i B", 'is_active' => 0]);

            $this->delete('/admin/katalog/'.$product->id)->assertSessionHas('success');
            $this->assertDatabaseMissing('products', ['id' => $product->id]);
        }
    }

    // ---------------------------------------------------------------- Review

    public function test_review_dibaca_kedua_role_dihapus_hanya_admin(): void
    {
        $m1 = Message::create(['name' => 'Budi', 'subject' => 'Review', 'message' => 'Enak sekali']);
        $m2 = Message::create(['name' => 'Sari', 'subject' => 'Review', 'message' => 'Gurih']);

        $this->actingAs($this->editor)->get('/admin/review')->assertOk()->assertSee('Budi')->assertSee('Review')->assertDontSee('Pesan Pengunjung');
        $this->patch('/admin/review/'.$m1->getRouteKey().'/dibaca')->assertSessionHas('success');
        $this->assertTrue($m1->fresh()->is_read);
        $this->get('/admin/review')->assertDontSee('onsubmit="return confirm(\'Hapus review', false);

        $this->actingAs($this->admin)->get('/admin/review')->assertOk()->assertSee('Hapus');
        $this->patch('/admin/review/'.$m2->getRouteKey().'/dibaca')->assertSessionHas('success');
        $this->delete('/admin/review/'.$m2->id)->assertSessionHas('success');
        $this->assertDatabaseMissing('messages', ['id' => $m2->id]);
    }

    // ---------------------------------------------------------------- Artikel + Kategori (Editor)

    public function test_kategori_crud_dari_halaman_artikel(): void
    {
        $this->actingAs($this->editor);
        $this->get('/admin/artikel')->assertOk()->assertSee('Kelola Kategori');
        $this->get('/admin/kategori')->assertRedirect('/admin/artikel');

        // Tambah
        $this->post('/admin/kategori', ['name' => 'Resep Keluarga', 'description' => 'Resep turun-temurun'])->assertSessionHasNoErrors()->assertSessionHas('success');
        $cat = Category::where('name', 'Resep Keluarga')->firstOrFail();
        $this->assertSame('resep-keluarga', $cat->slug);

        // Validasi: nama wajib & unik
        $this->post('/admin/kategori', ['name' => ''])->assertSessionHasErrors('name');
        $this->post('/admin/kategori', ['name' => 'Resep Keluarga'])->assertSessionHasErrors('name');

        // Ubah (slug mengikuti nama, tetap unik)
        $this->put('/admin/kategori/'.$cat->id, ['name' => 'Resep Warisan', 'description' => 'x'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('categories', ['id' => $cat->id, 'name' => 'Resep Warisan', 'slug' => 'resep-warisan']);
        $this->put('/admin/kategori/'.$cat->id, ['name' => 'Resep Warisan', 'description' => 'tanpa ganti nama'])->assertSessionHasNoErrors();

        // Hapus (kosong -> berhasil)
        $this->delete('/admin/kategori/'.$cat->id)->assertSessionHas('success');
        $this->assertDatabaseMissing('categories', ['id' => $cat->id]);
    }

    public function test_kategori_yang_masih_dipakai_artikel_tidak_bisa_dihapus(): void
    {
        $this->actingAs($this->editor);
        $cat = Category::create(['name' => 'Berita Uji', 'slug' => 'berita-uji']);
        Post::create(['category_id' => $cat->id, 'title' => 'A', 'slug' => 'a', 'excerpt' => 'e', 'body' => 'b', 'status' => 'draft']);

        $this->delete('/admin/kategori/'.$cat->id)->assertSessionHasErrors('category');
        $this->assertDatabaseHas('categories', ['id' => $cat->id]);
        $this->get('/admin/artikel')->assertOk(); // halaman tetap normal
    }

    public function test_artikel_crud_dan_filter_per_kategori(): void
    {
        $this->actingAs($this->editor);
        $a = Category::create(['name' => 'Kategori A', 'slug' => 'kategori-a']);
        $b = Category::create(['name' => 'Kategori B', 'slug' => 'kategori-b']);

        $payload = fn (string $title, Category $c) => [
            'title' => $title, 'category_id' => $c->id, 'excerpt' => 'Ringkasan', 'body' => "Paragraf satu\n\nParagraf dua",
            'status' => 'published', 'image' => UploadedFile::fake()->image('c.jpg'),
        ];

        $this->post('/admin/artikel', $payload('Judul Di A', $a))->assertSessionHasNoErrors()->assertSessionHas('success');
        $this->post('/admin/artikel', $payload('Judul Di B', $b))->assertSessionHasNoErrors();
        $post = Post::where('title', 'Judul Di A')->firstOrFail();
        $this->assertSame($this->editor->id, $post->author_id);
        $this->assertNotNull($post->published_at);
        Storage::disk('public')->assertExists($post->image_path);

        // Validasi
        $this->post('/admin/artikel', ['title' => 'x'])->assertSessionHasErrors(['category_id', 'excerpt', 'body', 'status']);
        $this->post('/admin/artikel', $payload('Y', $a) + [])->assertSessionHasNoErrors();
        $this->post('/admin/artikel', array_merge($payload('Z', $a), ['category_id' => 9999]))->assertSessionHasErrors('category_id');

        // Filter per kategori
        $this->get('/admin/artikel?kategori='.$a->id)->assertOk()->assertSee('Judul Di A')->assertDontSee('Judul Di B');
        $this->get('/admin/artikel?kategori='.$b->id)->assertOk()->assertSee('Judul Di B')->assertDontSee('Judul Di A');
        $this->get('/admin/artikel?kategori=99999')->assertOk()->assertSee('Judul Di A')->assertSee('Judul Di B'); // ID tak dikenal = semua
        $this->get('/admin/artikel')->assertOk()->assertSee('Judul Di A')->assertSee('Judul Di B');

        // Pindah kategori lewat Ubah
        $this->put('/admin/artikel/'.$post->id, ['title' => 'Judul Di A', 'category_id' => $b->id, 'excerpt' => 'Ringkasan', 'body' => 'Isi', 'status' => 'draft'])->assertSessionHasNoErrors();
        $this->assertSame($b->id, $post->fresh()->category_id);
        $this->assertNull($post->fresh()->published_at);

        // Hapus (foto ikut terhapus)
        $path = $post->fresh()->image_path;
        $this->delete('/admin/artikel/'.$post->id)->assertSessionHas('success');
        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
        Storage::disk('public')->assertMissing($path);

        // Artikel terbit tampil di halaman publik, kategori pada filter publik
        $this->get('/artikel')->assertOk()->assertSee('Judul Di B');
        $this->get('/artikel?category=kategori-b')->assertOk()->assertSee('Judul Di B');
    }

    // ---------------------------------------------------------------- Galeri (Editor)

    public function test_galeri_crud_editor(): void
    {
        $this->actingAs($this->editor)->get('/admin/galeri')->assertOk();
        $this->post('/admin/galeri', ['title' => 'Foto Uji', 'photo' => UploadedFile::fake()->image('g.jpg'), 'is_featured' => 1])->assertSessionHasNoErrors();
        $g = Gallery::where('title', 'Foto Uji')->firstOrFail();
        Storage::disk('public')->assertExists($g->file_path);
        $this->post('/admin/galeri', ['title' => 'Tanpa Foto'])->assertSessionHasErrors('photo');

        $this->put('/admin/galeri/'.$g->id, ['title' => 'Foto Uji B'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('galleries', ['id' => $g->id, 'title' => 'Foto Uji B']);

        $this->delete('/admin/galeri/'.$g->id)->assertSessionHas('success');
        $this->assertDatabaseMissing('galleries', ['id' => $g->id]);
    }

    // ---------------------------------------------------------------- Profil Perusahaan (Editor)

    public function test_editor_dapat_mengubah_dan_menyimpan_profil_perusahaan(): void
    {
        $this->actingAs($this->editor)->get('/admin/profil')->assertOk()->assertSee('Simpan Profil');

        $data = ['history_title' => 'Judul Baru', 'history' => 'Sejarah baru', 'purpose' => 'Tujuan baru', 'vision' => 'Visi baru', 'mission' => 'Misi baru'];
        $this->put('/admin/profil', $data)->assertSessionHasNoErrors()->assertSessionHas('success');
        $this->assertDatabaseHas('company_profiles', $data);
        $this->assertSame(1, CompanyProfile::count()); // diperbarui, bukan menambah baris
        $this->get('/admin/profil')->assertSee('Judul Baru')->assertSee('Visi baru');
        $this->get('/profil')->assertOk()->assertSee('Judul Baru'); // tampil di halaman publik

        $this->put('/admin/profil', ['history_title' => ''] + $data)->assertSessionHasErrors('history_title');
    }

    // ---------------------------------------------------------------- Pengaturan Web (Editor)

    public function test_editor_dapat_mengubah_pengaturan_web(): void
    {
        $this->actingAs($this->editor)->get('/admin/pengaturan')->assertOk()->assertSee('Pengaturan Web');

        $this->put('/admin/pengaturan', [
            'company_name' => 'Simping Uji', 'email' => 'uji@example.com', 'whatsapp' => '+62 812-3456-7890',
            'instagram' => 'https://instagram.com/uji', 'logo' => UploadedFile::fake()->image('logo.png'),
        ])->assertSessionHasNoErrors()->assertSessionHas('success');

        $s = Setting::firstOrFail();
        $this->assertSame('Simping Uji', $s->company_name);
        $this->assertSame('628123456789'.'0', $s->whatsapp);
        $this->assertSame('https://instagram.com/uji', $s->instagram);
        Storage::disk('public')->assertExists($s->logo_path);

        $this->put('/admin/pengaturan', ['company_name' => '', 'instagram' => 'bukan-url'])->assertSessionHasErrors(['company_name', 'instagram']);
    }

    public function test_perubahan_pengaturan_web_tampil_di_website_publik(): void
    {
        // Tidak ada view yang dirender sebelum PUT (data situs di-cache per instance aplikasi dalam satu tes).
        $this->actingAs($this->editor)->put('/admin/pengaturan', ['company_name' => 'Simping Uji Publik'])->assertSessionHasNoErrors();
        $this->get('/')->assertOk()->assertSee('Simping Uji Publik');
    }

    // ---------------------------------------------------------------- Manajemen User (Editor)

    public function test_editor_crud_user(): void
    {
        $this->actingAs($this->editor)->get('/admin/pengguna')->assertOk()->assertSee('Manajemen User');

        $this->post('/admin/pengguna', ['name' => 'Staf Baru', 'username' => 'stafbaru', 'email' => 'staf@example.com', 'role' => 'admin', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123'])
            ->assertSessionHasNoErrors();
        $u = User::where('username', 'stafbaru')->firstOrFail();
        $this->assertNotSame('rahasia123', $u->password);
        $this->assertTrue(\Hash::check('rahasia123', $u->password));

        // Validasi
        $this->post('/admin/pengguna', ['name' => 'X', 'username' => 'stafbaru', 'email' => 'staf@example.com', 'role' => 'superuser', 'password' => '123', 'password_confirmation' => '456'])
            ->assertSessionHasErrors(['username', 'email', 'role', 'password']);

        // Ubah tanpa ganti password, lalu ganti password
        $this->put('/admin/pengguna/'.$u->id, ['name' => 'Staf Ubah', 'username' => 'stafbaru', 'email' => 'staf@example.com', 'role' => 'admin'])->assertSessionHasNoErrors();
        $this->assertTrue(\Hash::check('rahasia123', $u->fresh()->password));
        $this->put('/admin/pengguna/'.$u->id, ['name' => 'Staf Ubah', 'username' => 'stafbaru', 'email' => 'staf@example.com', 'role' => 'admin', 'password' => 'baru12345', 'password_confirmation' => 'baru12345'])->assertSessionHasNoErrors();
        $this->assertTrue(\Hash::check('baru12345', $u->fresh()->password));

        $this->delete('/admin/pengguna/'.$u->id)->assertSessionHas('success');
        $this->assertDatabaseMissing('users', ['id' => $u->id]);
    }

    public function test_pengaman_akun_terakhir_dan_akun_sendiri(): void
    {
        $this->actingAs($this->editor);
        $payload = fn (User $u, string $role) => ['name' => $u->name, 'username' => $u->username, 'email' => $u->email, 'role' => $role];

        // Tidak bisa hapus diri sendiri / mengubah role sendiri
        $this->delete('/admin/pengguna/'.$this->editor->id)->assertSessionHasErrors('user');
        $this->put('/admin/pengguna/'.$this->editor->id, $payload($this->editor, 'admin'))->assertSessionHasErrors('role');
        $this->assertSame('editor', $this->editor->fresh()->role);

        // Admin terakhir tidak bisa dihapus / diturunkan
        $this->delete('/admin/pengguna/'.$this->admin->id)->assertSessionHasErrors('user');
        $this->put('/admin/pengguna/'.$this->admin->id, $payload($this->admin, 'editor'))->assertSessionHasErrors('role');
        $this->assertSame('admin', $this->admin->fresh()->role);

        // Editor lain ada -> editor pertama boleh dihapus oleh editor kedua, tetapi editor terakhir tidak
        $e2 = User::create(['name' => 'Editor 2', 'username' => 'editor2', 'email' => 'e2@example.com', 'role' => 'editor', 'password' => 'password123']);
        $this->actingAs($e2)->delete('/admin/pengguna/'.$this->editor->id)->assertSessionHas('success');
        $this->assertDatabaseMissing('users', ['id' => $this->editor->id]);
        $e3 = User::create(['name' => 'Editor 3', 'username' => 'editor3', 'email' => 'e3@example.com', 'role' => 'editor', 'password' => 'password123']);
        $this->actingAs($e3)->delete('/admin/pengguna/'.$e2->id)->assertSessionHas('success');
        // e3 kini editor terakhir: tidak ada yang bisa menghapus/menurunkannya selain dirinya (dan itu dilarang)
        $this->assertSame(1, User::where('role', 'editor')->count());
    }

    // ---------------------------------------------------------------- Pemesanan & Laporan (Admin)

    public function test_admin_pemesanan_dan_laporan_masih_berfungsi(): void
    {
        $product = Product::first();
        $product->update(['price' => 10000, 'is_active' => true]);

        $this->actingAs($this->admin)->get('/admin/pemesanan')->assertOk()->assertSee('Tambah Pesanan Offline')->assertSee('Tambah Pesanan Online');
        $this->get('/admin/pemesanan/tambah-offline')->assertOk()->assertSee('Tambah Pesanan Offline');
        $this->get('/admin/pemesanan/tambah-online')->assertOk()->assertSee('Tambah Pesanan Online');

        $this->post('/admin/pemesanan/offline', [
            'customer_name' => 'Pembeli Offline', 'ordered_at' => now()->format('Y-m-d'), 'status' => 'selesai',
            'payment_status' => 'sudah_dibayar', 'payment_method' => 'tunai',
            'items' => [['product_id' => $product->id, 'quantity' => 3]],
        ])->assertSessionHasNoErrors();
        $order = Order::firstOrFail();
        $this->assertEquals(30000, (float) $order->total);

        $this->get('/admin/pemesanan/'.$order->id)->assertOk()->assertSee('Pembeli Offline');
        $this->patch('/admin/pemesanan/'.$order->getRouteKey().'/status', ['status' => 'dibatalkan'])->assertSessionHas('success');
        $this->patch('/admin/pemesanan/'.$order->getRouteKey().'/pembayaran', ['payment_status' => 'belum_dibayar'])->assertSessionHas('success');
        $this->patch('/admin/pemesanan/'.$order->getRouteKey().'/status', ['status' => 'selesai']);

        $this->get('/admin/laporan-penjualan')->assertOk();
        $this->get('/admin/laporan-penjualan/excel')->assertOk()->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    }

    // ---------------------------------------------------------------- Pesanan online/offline & pemasukan

    public function test_pesanan_online_diinput_admin_dan_pemasukan_hanya_dari_yang_dibayar(): void
    {
        $product = Product::first();
        $product->update(['price' => 10000, 'is_active' => true]);
        $this->actingAs($this->admin);

        $base = ['ordered_at' => now()->format('Y-m-d'), 'items' => [['product_id' => $product->id, 'quantity' => 2]]];

        // Online wajib: nama, nomor WhatsApp, alamat
        $this->post('/admin/pemesanan/online', $base + ['status' => 'baru', 'payment_status' => 'belum_dibayar'])
            ->assertSessionHasErrors(['customer_name', 'customer_phone', 'address']);
        $this->assertSame(0, Order::count());

        $online = $base + ['customer_name' => 'Ibu WA', 'customer_phone' => '081234567890', 'address' => 'Jl. Kaum 1'];

        // Online belum dibayar -> tersimpan sebagai online tetapi belum jadi pemasukan
        $this->post('/admin/pemesanan/online', $online + ['status' => 'dikonfirmasi', 'payment_status' => 'belum_dibayar'])->assertSessionHasNoErrors();
        // Online sudah dibayar (Rp 20.000), meski belum selesai
        $this->post('/admin/pemesanan/online', $online + ['status' => 'diproses', 'payment_status' => 'sudah_dibayar', 'payment_method' => 'transfer'])->assertSessionHasNoErrors();
        // Online sudah dibayar lalu dibatalkan -> tidak dihitung
        $this->post('/admin/pemesanan/online', $online + ['status' => 'dibatalkan', 'payment_status' => 'sudah_dibayar', 'payment_method' => 'qris'])->assertSessionHasNoErrors();
        // Offline sudah dibayar (Rp 20.000) & offline belum dibayar
        $this->post('/admin/pemesanan/offline', $base + ['status' => 'selesai', 'payment_status' => 'sudah_dibayar', 'payment_method' => 'tunai'])->assertSessionHasNoErrors();
        $this->post('/admin/pemesanan/offline', $base + ['status' => 'baru', 'payment_status' => 'belum_dibayar'])->assertSessionHasNoErrors();

        $this->assertSame(3, Order::where('source', 'online')->count());
        $this->assertSame(2, Order::where('source', 'offline')->count());
        $this->assertSame('Pelanggan Offline', Order::where('source', 'offline')->first()->customer_name);
        $this->assertSame($this->admin->id, Order::where('source', 'online')->first()->created_by);
        $this->assertEquals(20000, (float) Order::counted()->where('source', 'online')->sum('total'));
        $this->assertEquals(20000, (float) Order::counted()->where('source', 'offline')->sum('total'));

        $this->get('/admin/pemesanan')->assertOk()
            ->assertSee('Pemasukan Online')->assertSee('Pemasukan Offline')->assertSee('Total Pemasukan')
            ->assertViewHas('income', fn ($i) => $i['online'] == 20000 && $i['offline'] == 20000 && $i['total'] == 40000 && $i['pending_count'] === 2);

        // Filter sumber ikut menghitung ulang
        $this->get('/admin/pemesanan?source=online')->assertViewHas('income', fn ($i) => $i['online'] == 20000 && $i['offline'] == 0 && $i['total'] == 20000);

        // Mengubah pembayaran dari admin langsung memengaruhi pemasukan
        $unpaid = Order::where('source', 'online')->where('payment_status', 'belum_dibayar')->firstOrFail();
        $this->patch('/admin/pemesanan/'.$unpaid->getRouteKey().'/pembayaran', ['payment_status' => 'sudah_dibayar', 'payment_method' => 'transfer'])->assertSessionHas('success');
        $this->get('/admin/pemesanan')->assertViewHas('income', fn ($i) => $i['online'] == 40000 && $i['total'] == 60000);

        // Laporan memakai aturan yang sama
        $this->get('/admin/laporan-penjualan')->assertOk()->assertViewHas('summary', fn ($s) => $s['revenue'] == 60000 && $s['transactions'] === 3);
        $this->get('/admin/laporan-penjualan/excel')->assertOk();
    }

    public function test_perihal_kontak_hanya_review_dan_kerja_sama_dan_form_pemesanan_online_publik_dihapus(): void
    {
        $html = $this->get('/kontak')->assertOk()->getContent();
        $this->assertStringContainsString('value="Review"', $html);
        $this->assertStringContainsString('value="Kerja sama"', $html);
        foreach (['Pemesanan Online', 'Pesan Online', 'Kirim Pesanan', 'value="Penilaian"', 'value="Lainnya"'] as $gone) {
            $this->assertStringNotContainsString($gone, $html);
        }
        $this->post('/pesan-online', [])->assertNotFound();

        // Kirim review & kerja sama tetap berfungsi
        $this->post('/kirim-pesan', ['name' => 'Budi', 'subject' => 'Review', 'message' => 'Enak'])->assertSessionHasNoErrors();
        $this->post('/kirim-pesan', ['name' => 'PT Mitra', 'phone' => '0811111111', 'subject' => 'Kerja sama', 'message' => 'Ajakan kerja sama'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('messages', ['name' => 'Budi', 'subject' => 'Review']);
        $this->assertDatabaseHas('messages', ['name' => 'PT Mitra', 'subject' => 'Kerja sama']);
        $this->post('/kirim-pesan', ['name' => 'X', 'subject' => 'Pemesanan Online', 'message' => 'x'])->assertSessionHasErrors('subject');
        $this->post('/kirim-pesan', ['name' => 'X', 'subject' => 'Lainnya', 'message' => 'x'])->assertSessionHasErrors('subject');
    }

    // ---------------------------------------------------------------- Login & publik

    public function test_login_kedua_role_dan_logout(): void
    {
        $this->post('/login', ['role' => 'admin', 'login' => 'adminsimping1903', 'password' => 'Adminsimping1903!!'])->assertRedirect('/admin');
        $this->post('/logout')->assertRedirect('/login');

        $this->post('/login', ['role' => 'editor', 'login' => 'editorsimping1903@gmail.com', 'password' => 'Editorsimpingtehina1903!'])->assertRedirect('/admin');
        $this->post('/logout');

        $this->post('/login', ['role' => 'editor', 'login' => 'adminsimping1903', 'password' => 'Adminsimping1903!!'])->assertSessionHasErrors('credentials');
    }

    public function test_halaman_publik_tidak_rusak(): void
    {
        foreach (['/', '/katalog', '/profil', '/artikel', '/galeri', '/kontak', '/media-sosial', '/login'] as $path) {
            $this->get($path)->assertOk();
        }
    }

    private function makeOrder(): Order
    {
        $product = Product::first();
        $product->update(['price' => 5000]);
        $this->actingAs($this->admin)->post('/admin/pemesanan/offline', [
            'ordered_at' => now()->format('Y-m-d'), 'status' => 'baru', 'payment_status' => 'belum_dibayar',
            'items' => [['product_id' => $product->id, 'quantity' => 1]],
        ])->assertSessionHasNoErrors();
        auth()->logout();

        return Order::firstOrFail();
    }
}
