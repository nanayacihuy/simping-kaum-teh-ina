<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** Kategori Artikel — khusus Editor (role:editor di routes/web.php). */
class CategoryController extends Controller
{
    /** Kategori dikelola dari halaman Artikel; alamat lama /admin/kategori diarahkan ke sana. */
    public function index()
    {
        return redirect()->route('admin.posts.index');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['name']);
        Category::create($data);

        return back()->with(['success' => 'Kategori berhasil ditambahkan.', 'open_categories' => true]);
    }

    public function update(Request $request, Category $category)
    {
        $data = $this->validated($request, $category);
        $data['slug'] = $this->uniqueSlug($data['name'], $category->id);
        $category->update($data);

        return back()->with(['success' => 'Kategori berhasil diperbarui.', 'open_categories' => true]);
    }

    public function destroy(Category $category)
    {
        if ($category->posts()->exists()) {
            return back()->with('open_categories', true)->withErrors(['category' => "Kategori \"{$category->name}\" masih dipakai oleh {$category->posts()->count()} artikel. Pindahkan atau hapus artikelnya terlebih dahulu."]);
        }
        $category->delete();

        return back()->with(['success' => 'Kategori berhasil dihapus.', 'open_categories' => true]);
    }

    private function validated(Request $request, ?Category $category = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('categories', 'name')->ignore($category?->id)],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'kategori';
        $slug = $base;
        $i = 2;
        while (Category::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
