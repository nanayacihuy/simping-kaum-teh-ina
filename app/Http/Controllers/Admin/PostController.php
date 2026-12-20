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

    public function index(Request $request)
    {
        $categories = Category::withCount('posts')->orderBy('name')->get();
        // Filter per kategori memakai ID (tetap valid walau nama/slug kategori diubah); ID tak dikenal = semua artikel.
        $activeCategory = $categories->firstWhere('id', (int) $request->query('kategori'));

        return view('admin.posts', [
            'posts' => Post::with('category')
                ->when($activeCategory, fn ($q) => $q->where('category_id', $activeCategory->id))
                ->latest()
                ->get(),
            'categories' => $categories,
            'activeCategory' => $activeCategory,
            'totalPosts' => $categories->sum('posts_count'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['slug'] ?? null, $data['title']);
        $data['author_id'] = $request->user()->id;
        $data['published_at'] = $data['status'] === 'published' ? now() : null;
        $data = $this->applyImage($request, $data, 'image', 'image_path', 'articles');
        Post::create($data);

        return back()->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function update(Request $request, Post $post)
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['slug'] ?? null, $data['title'], $post->id);
        $data['published_at'] = $data['status'] === 'published' ? ($post->published_at ?? now()) : null;
        $data = $this->applyImage($request, $data, 'image', 'image_path', 'articles', $post->image_path);
        $post->update($data);

        return back()->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Post $post)
    {
        $this->deleteImage($post->image_path);
        $post->delete();

        return back()->with('success', 'Artikel berhasil dihapus.');
    }

    private function validated(Request $request): array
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

    private function uniqueSlug(?string $slug, string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($slug ?: $title) ?: 'artikel';
        $slug = $base;
        $i = 2;
        while (Post::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

}
