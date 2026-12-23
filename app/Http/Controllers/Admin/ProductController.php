<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ManagesImages;
use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Katalog / Daftar Menu — dipakai bersama oleh Admin dan Editor. */
class ProductController extends Controller
{
    use ManagesImages;

    /** Tampilkan daftar produk. */
    public function index()
    {
        return view('admin.products', ['products' => Product::orderBy('sort_order')->orderBy('name')->get()]);
    }

    /** Simpan produk baru. */
    public function store(Request $request)
    {
        $data = $this->validateProduct($request);
        $data = $this->handleImageUpload($request, $data, 'image', 'image_path', 'products');
        Product::create($data);

        return back()->with('success', 'Menu berhasil ditambahkan.');
    }

    /** Perbarui produk. */
    public function update(Request $request, Product $product)
    {
        $data = $this->validateProduct($request, $product);
        $data = $this->handleImageUpload($request, $data, 'image', 'image_path', 'products', $product->image_path);
        $product->update($data);

        return back()->with('success', 'Menu berhasil diperbarui.');
    }

    /** Hapus produk. */
    public function destroy(Product $product)
    {
        $this->deleteImage($product->image_path);
        $product->delete();

        return back()->with('success', 'Menu berhasil dihapus.');
    }

    /** Aturan validasi input form. */
    private function validateProduct(Request $request, ?Product $product = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('products', 'name')->ignore($product?->id)],
            'badge' => ['nullable', 'string', 'max:100'],
            'price' => ['nullable', 'numeric', 'min:0', 'max:9999999999'],
            'description' => ['required', 'string', 'max:2000'],
            'detail' => ['nullable', 'string', 'max:5000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'is_active' => ['required', 'boolean'],
        ], $this->imageMessages('image'));
        // File foto diproses terpisah oleh handleImageUpload()
        unset($data['image']);
        $data['is_active'] = (bool) $data['is_active'];
        $data['price'] = $request->filled('price') ? $data['price'] : null;

        return $data;
    }

}
