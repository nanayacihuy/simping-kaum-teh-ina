<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ManagesImages;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** Artikel — khusus Editor (role:editor di routes/web.php). Kategori dikelola dari halaman yang sama. */
class PostController extends Controller
{
    use ManagesImages;

    /** Tampilkan daftar artikel. */
    public function index(Request $request)
    {
        $categories = Category::withCount('posts')->orderBy('name')->get();
        // Filter per kategori memakai ID (tetap valid walau nama/slug kategori diubah); ID tak dikenal = semua artikel.
        $activeCategory = $categories->firstWhere('slug', (string) $request->query('kategori'));

        // Ambil artikel terbaru; jika kategori dipilih, saring dulu
        $query = Post::with('category');
        if ($activeCategory) {
            $query->where('category_id', $activeCategory->id);
        }
        $posts = $query->latest()->get();

        return view('admin.posts', [
            'posts' => $posts,
            'categories' => $categories,
            'activeCategory' => $activeCategory,
            'totalPosts' => $categories->sum('posts_count'),
        ]);
    }

    /** Simpan artikel baru. */
    public function store(Request $request)
    {
        $data = $this->validatePost($request);
        $data['slug'] = $this->createUniqueSlug($data['slug'] ?? null, $data['title']);
        $data['author_id'] = $request->user()->id;
        $data['published_at'] = $data['status'] === 'published' ? now() : null;
        $data = $this->handleImageUpload($request, $data, 'image', 'image_path', 'articles');
        Post::create($data);

        return back()->with('success', 'Artikel berhasil ditambahkan.');
    }

    /** Perbarui artikel. */
    public function update(Request $request, Post $post)
    {
        $data = $this->validatePost($request);
        $data['slug'] = $this->createUniqueSlug($data['slug'] ?? null, $data['title'], $post->id);
        $data['published_at'] = $data['status'] === 'published' ? ($post->published_at ?? now()) : null;
        $data = $this->handleImageUpload($request, $data, 'image', 'image_path', 'articles', $post->image_path);
        $post->update($data);

        return back()->with('success', 'Artikel berhasil diperbarui.');
    }

    /** Hapus artikel. */
    public function destroy(Post $post)
    {
        $this->deleteImage($post->image_path);
        $post->delete();

        return back()->with('success', 'Artikel berhasil dihapus.');
    }

    /** Aturan validasi input form. */
    private function validatePost(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'alpha_dash'],
            'category_id' => ['required', 'exists:categories,id'],
            'excerpt' => ['required', 'string', 'max:500'],
            'body' => ['required', 'string', 'max:50000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(['draft', 'published'])],
        ], $this->imageMessages('image'));
        unset($data['image']);

        return $data;
    }

    /** Slug = teks untuk URL, contoh "Simping Enak" menjadi "simping-enak". Harus unik. */
    private function createUniqueSlug(?string $slug, string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($slug ?: $title) ?: 'artikel';
        $slug = $base;
        $number = 2;

        // Selama slug sudah dipakai data lain, tambahkan angka: judul-2, judul-3, dst.
        while (true) {
            $query = Post::where('slug', $slug);

            // Saat mengubah data, abaikan data itu sendiri
            if ($ignoreId) {
                $query->where('id', '!=', $ignoreId);
            }

            if (! $query->exists()) {
                break;
            }

            $slug = $base.'-'.$number;
            $number++;
        }

        return $slug;
    }

}
