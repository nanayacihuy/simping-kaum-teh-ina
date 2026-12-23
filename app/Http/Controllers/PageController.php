<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Message;
use App\Models\Post;
use App\Models\Product;
use Illuminate\Http\Request;

/**
 * Controller halaman publik (tanpa login).
 * Alurnya: Route → method di sini → ambil data lewat Model → tampilkan Blade.
 */
class PageController extends Controller
{
    /** Beranda: cuplikan produk, artikel, galeri, dan review. */
    public function home()
    {
        // 4 produk aktif pertama sesuai urutan
        $products = Product::active()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->take(4)
            ->get();

        // 3 artikel terbaru yang sudah terbit
        $articles = Post::with('category')
            ->published()
            ->latest('published_at')
            ->take(3)
            ->get();

        // 4 foto galeri: yang unggulan didahulukan, sisanya diisi yang terbaru
        $galleries = Gallery::orderByDesc('is_featured')
            ->latest()
            ->latest('id')
            ->take(4)
            ->get();

        // 3 review terbaru. Nomor telepon sengaja tidak diambil.
        $reviews = Message::reviews()
            ->latest()
            ->take(3)
            ->get(['id', 'name', 'message', 'created_at']);

        return view('public.beranda', [
            'products' => $products,
            'articles' => $articles,
            'galleries' => $galleries,
            'reviews' => $reviews,
        ]);
    }

    /** Katalog: semua produk yang aktif. */
    public function catalog()
    {
        $products = Product::active()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('public.katalog', ['products' => $products]);
    }

    public function profile()
    {
        return view('public.profil', ['profile' => CompanyProfile::first()]);
    }

    public function articles(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $category = (string) $request->query('category', '');

        // Langkah 1: mulai dari semua artikel yang sudah terbit
        $query = Post::with('category')->published();

        // Langkah 2: jika ada kata pencarian, cari di judul ATAU ringkasan.
        // Dibungkus where() agar "ATAU" tidak merusak syarat "sudah terbit".
        if ($search !== '') {
            $query->where(function ($group) use ($search) {
                $group->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }

        // Langkah 3: jika kategori dipilih, saring berdasarkan slug kategori
        if ($category !== '') {
            $query->whereHas('category', function ($categoryQuery) use ($category) {
                $categoryQuery->where('slug', $category);
            });
        }

        // Langkah 4: urutkan dan bagi 9 artikel per halaman
        $articles = $query->latest('published_at')->paginate(9)->withQueryString();

        return view('public.artikel', [
            'articles' => $articles,
            'categories' => Category::orderBy('name')->get(),
            'search' => $search,
            'activeCategory' => $category,
        ]);
    }

    /** Detail artikel. firstOrFail: jika slug tidak ditemukan, tampil halaman 404. */
    public function article(string $slug)
    {
        $article = Post::with('category')->published()->where('slug', $slug)->firstOrFail();

        return view('public.artikel-detail', ['article' => $article]);
    }

    public function gallery()
    {
        return view('public.galeri', ['galleries' => Gallery::latest()->latest('id')->get()]);
    }

    public function contact()
    {
        return view('public.kontak');
    }

    public function social()
    {
        return view('public.media-sosial');
    }
}
