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

    /** Simpan kategori baru. */
    public function store(Request $request)
    {
        $data = $this->validateCategory($request);
        $data['slug'] = $this->createUniqueSlug($data['name']);
        Category::create($data);

        return back()->with(['success' => 'Kategori berhasil ditambahkan.', 'open_categories' => true]);
    }

    /** Perbarui kategori. */
    public function update(Request $request, Category $category)
    {
        $data = $this->validateCategory($request, $category);
        $data['slug'] = $this->createUniqueSlug($data['name'], $category->id);
        $category->update($data);

        return back()->with(['success' => 'Kategori berhasil diperbarui.', 'open_categories' => true]);
    }

    /** Hapus kategori. */
    public function destroy(Category $category)
    {
        if ($category->posts()->exists()) {
            return back()->with('open_categories', true)->withErrors(['category' => "Kategori \"{$category->name}\" masih dipakai oleh {$category->posts()->count()} artikel. Pindahkan atau hapus artikelnya terlebih dahulu."]);
        }
        $category->delete();

        return back()->with(['success' => 'Kategori berhasil dihapus.', 'open_categories' => true]);
    }

    /** Aturan validasi input form. */
    private function validateCategory(Request $request, ?Category $category = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('categories', 'name')->ignore($category?->id)],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);
    }

    /** Slug = teks untuk URL, contoh "Simping Enak" menjadi "simping-enak". Harus unik. */
    private function createUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'kategori';
        $slug = $base;
        $number = 2;

        // Selama slug sudah dipakai data lain, tambahkan angka: judul-2, judul-3, dst.
        while (true) {
            $query = Category::where('slug', $slug);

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
