<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ManagesImages;
use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    use ManagesImages;

    public function index()
    {
        return view('admin.galleries', ['galleries' => Gallery::latest()->latest('id')->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, true);
        $data['file_path'] = $this->storeImage($request, 'photo', 'gallery');
        Gallery::create($data);

        return back()->with('success', 'Foto berhasil ditambahkan.');
    }

    public function update(Request $request, Gallery $gallery)
    {
        $data = $this->validated($request, false);
        // Foto galeri wajib ada: hanya bisa diganti, tidak bisa dikosongkan.
        if ($request->hasFile('photo')) {
            $data['file_path'] = $this->storeImage($request, 'photo', 'gallery');
            $this->deleteImage($gallery->file_path);
        }
        $gallery->update($data);

        return back()->with('success', 'Foto berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery)
    {
        $this->deleteImage($gallery->file_path);
        $gallery->delete();

        return back()->with('success', 'Foto berhasil dihapus.');
    }

    private function validated(Request $request, bool $photoRequired): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'caption' => ['nullable', 'string', 'max:1000'],
            'alt_text' => ['nullable', 'string', 'max:255'],
            'photo' => [$photoRequired ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], $this->imageMessages('photo'));
        unset($data['photo']);
        $data['is_featured'] = $request->boolean('is_featured');

        return $data;
    }

}
