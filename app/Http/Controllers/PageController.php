<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Message;
use App\Models\Post;
use App\Models\Product;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('public.beranda', [
            'products' => Product::active()->orderBy('sort_order')->orderBy('name')->take(4)->get(),
            'articles' => Post::with('category')->published()->latest('published_at')->take(3)->get(),
            'galleries' => Gallery::where('is_featured', true)->latest()->latest('id')->take(4)->get(),
            'reviews' => Message::reviews()->latest()->take(6)->get(['id', 'name', 'message', 'created_at']),
        ]);
    }

    public function catalog()
    {
        return view('public.katalog', [
            'products' => Product::active()->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function profile()
    {
        return view('public.profil', ['profile' => CompanyProfile::first()]);
    }

    public function articles(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $category = (string) $request->query('category', '');

        $articles = Post::with('category')->published()
            ->when($search !== '', fn ($q) => $q->where(fn ($q) => $q->where('title', 'like', "%{$search}%")->orWhere('excerpt', 'like', "%{$search}%")))
            ->when($category !== '', fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $category)))
            ->latest('published_at')->paginate(9)->withQueryString();

        return view('public.artikel', [
            'articles' => $articles,
            'categories' => Category::orderBy('name')->get(),
            'search' => $search,
            'activeCategory' => $category,
        ]);
    }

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
