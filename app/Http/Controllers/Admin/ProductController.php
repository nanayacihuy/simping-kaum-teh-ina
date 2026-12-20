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

    public function index()
    {
        return view('admin.products', ['products' => Product::orderBy('sort_order')->orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data = $this->applyImage($request, $data, 'image', 'image_path', 'products');
        Product::create($data);

        return back()->with('success', 'Menu berhasil ditambahkan.');
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validated($request, $product);
        $data = $this->applyImage($request, $data, 'image', 'image_path', 'products', $product->image_path);
        $product->update($data);

        return back()->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        $this->deleteImage($product->image_path);
        $product->delete();

        return back()->with('success', 'Menu berhasil dihapus.');
    }

    private function validated(Request $request, ?Product $product = null): array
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
        unset($data['image']);
        $data['is_active'] = (bool) $data['is_active'];
        $data['price'] = $request->filled('price') ? $data['price'] : null;

        return $data;
    }

}
