<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/** Penyimpanan, penggantian, dan penghapusan foto di disk "public" (storage/app/public). */
// Trait = kumpulan method yang bisa dipakai bersama oleh beberapa controller (lewat "use").
trait ManagesImages
{
    /** Pesan error upload dalam Bahasa Indonesia (menggantikan "failed to upload"). */
    protected function imageMessages(string $field, string $label = 'Foto'): array
    {
        // Batas ukuran dalam MB, angka nol di belakang koma dibuang (mis. 5.0 menjadi 5)
        $kb = upload_limit_kb();
        $mb = rtrim(rtrim(number_format($kb / 1024, 1, '.', ''), '0'), '.');

        return [
            "$field.uploaded" => "$label gagal diunggah. Ukuran maksimal $mb MB (periksa juga upload_max_filesize di php.ini).",
            "$field.image" => "$label harus berupa gambar.",
            "$field.mimes" => "$label harus berformat JPG, PNG, atau WEBP.",
            "$field.max" => "$label tidak boleh lebih dari $mb MB.",
        ];
    }

    /** Simpan file upload dan kembalikan path relatif (mis. "gallery/abc.jpg"). */
    protected function storeImage(Request $request, string $field, string $directory): string
    {
        $path = $request->file($field)->store($directory, 'public');

        abort_if($path === false, 500, 'Foto gagal disimpan ke storage.');

        return $path;
    }

    /** Hapus file lama dari storage (abaikan URL eksternal / path kosong). */
    protected function deleteImage(?string $path): void
    {
        $relative = media_path($path);

        if ($relative && ! preg_match('#^https?://#i', (string) $path)) {
            Storage::disk('public')->delete($relative);
        }
    }

    /**
     * Terapkan upload / penggantian / penghapusan foto pada array data yang akan disimpan.
     * - ada file baru  → simpan file baru, hapus file lama
     * - centang hapus  → hapus file lama, kosongkan path
     */
    protected function handleImageUpload(Request $request, array $data, string $field, string $column, string $directory, ?string $currentPath = null): array
    {
        if ($request->hasFile($field)) {
            $data[$column] = $this->storeImage($request, $field, $directory);
            $this->deleteImage($currentPath);
        } elseif ($currentPath && $request->boolean('remove_'.$field)) {
            $this->deleteImage($currentPath);
            $data[$column] = null;
        }

        return $data;
    }
}
