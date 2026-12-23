<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ManagesImages;
use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;

/** Galeri foto, khusus Editor. */
class GalleryController extends Controller
{
    use ManagesImages;

    /** Tampilkan daftar foto galeri. */
    public function index()
    {
        return view('admin.galleries', ['galleries' => Gallery::latest()->latest('id')->get()]);
    }

    /** Simpan foto galeri baru. */
    public function store(Request $request)
    {
        $data = $this->validateGallery($request, true);
        $data['file_path'] = $this->storeImage($request, 'photo', 'gallery');
        Gallery::create($data);

        return back()->with('success', 'Foto berhasil ditambahkan.');
    }

    /** Perbarui foto galeri. */
    public function update(Request $request, Gallery $gallery)
    {
        $data = $this->validateGallery($request, false);
        // Foto galeri wajib ada: hanya bisa diganti, tidak bisa dikosongkan.
        if ($request->hasFile('photo')) {
            $data['file_path'] = $this->storeImage($request, 'photo', 'gallery');
            $this->deleteImage($gallery->file_path);
        }
        $gallery->update($data);

        return back()->with('success', 'Foto berhasil diperbarui.');
    }

    /** Hapus foto galeri. */
    public function destroy(Gallery $gallery)
    {
        $this->deleteImage($gallery->file_path);
        $gallery->delete();

        return back()->with('success', 'Foto berhasil dihapus.');
    }

    /** Aturan validasi input form. */
    // Video boleh sampai 20 MB, foto 5 MB
    private function maxKb(Request $request): int
    {
        $isVideo = str_starts_with((string) $request->file('photo')?->getMimeType(), 'video/');

        return $isVideo ? 20480 : 5120;
    }

    private function validateGallery(Request $request, bool $photoRequired): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'caption' => ['nullable', 'string', 'max:1000'],
            'alt_text' => ['nullable', 'string', 'max:255'],
            'photo' => [$photoRequired ? 'required' : 'nullable', 'file', 'mimes:jpg,jpeg,png,webp,mp4,webm', 'max:'.$this->maxKb($request)],
        ], array_merge($this->imageMessages('photo'), [
            'photo.mimes' => 'File harus JPG, PNG, WEBP, MP4, atau WEBM.',
            'photo.max' => 'Ukuran maksimal: foto 5 MB, video 20 MB.',
        ]));
        unset($data['photo']);
        $data['is_featured'] = $request->boolean('is_featured');

        return $data;
    }

}
