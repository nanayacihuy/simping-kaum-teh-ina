<?php

// Fungsi bantu yang bisa dipanggil di controller maupun Blade.

use Illuminate\Support\Facades\Storage;

if (! function_exists('media_path')) {
    /** Normalkan path foto di database menjadi path relatif terhadap disk "public". */
    function media_path(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        $path = ltrim(str_replace('\\', '/', trim($path)), '/');
        $path = preg_replace('#^(public/|storage/)+#', '', $path);

        return $path !== '' ? $path : null;
    }
}

if (! function_exists('media_url')) {
    /**
     * URL file upload (disk "public"). Bila path kosong atau filenya tidak ada di storage,
     * dikembalikan placeholder agar tidak pernah muncul broken image.
     * Parameter ?v=<waktu ubah file> memastikan browser selalu memuat foto terbaru.
     */
    function media_url(?string $path): string
    {
        if (! $path) {
            return asset('images/placeholder.svg');
        }

        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }

        $relative = media_path($path);
        $disk = Storage::disk('public');

        if (! $relative || ! $disk->exists($relative)) {
            return asset('images/placeholder.svg');
        }

        return asset('storage/'.$relative).'?v='.$disk->lastModified($relative);
    }
}

if (! function_exists('ini_size_to_kb')) {
    /** Ubah ukuran dari php.ini (mis. "2M", "1G") menjadi KB. Kosong = tanpa batas. */
    function ini_size_to_kb(string $size): int
    {
        $size = trim($size);
        if ($size === '') {
            return PHP_INT_MAX;
        }

        $number = (int) $size;
        $unit = strtolower(substr($size, -1)); // huruf terakhir: g, m, atau k

        if ($unit === 'g') {
            return $number * 1024 * 1024;
        }
        if ($unit === 'm') {
            return $number * 1024;
        }
        if ($unit === 'k') {
            return $number;
        }

        return intdiv($number, 1024); // tanpa huruf berarti satuannya byte
    }
}

if (! function_exists('upload_limit_kb')) {
    /** Batas upload (KB): nilai terkecil antara aturan aplikasi (5 MB) dan php.ini. */
    function upload_limit_kb(int $appLimitKb = 5120): int
    {
        $uploadLimit = ini_size_to_kb((string) ini_get('upload_max_filesize'));
        $postLimit = ini_size_to_kb((string) ini_get('post_max_size'));

        return max(1, min($appLimitKb, $uploadLimit, $postLimit));
    }
}

if (! function_exists('wa_number')) {
    /** Nomor WhatsApp resmi (format 62...) dari config/site.php — tidak bergantung pada isi database. */
    function wa_number(): string
    {
        return preg_replace('/\D+/', '', (string) config('site.whatsapp'));
    }
}

if (! function_exists('wa_url')) {
    /** Link WhatsApp resmi: https://wa.me/6281284716441?text=... */
    function wa_url(?object $site = null, ?string $message = null): string
    {
        return 'https://wa.me/'.wa_number().'?text='.rawurlencode($message ?? config('site.whatsapp_message'));
    }
}

if (! function_exists('wa_display')) {
    /** Nomor WhatsApp untuk tampilan tanpa strip: 081284716441. */
    function wa_display(?object $site = null): string
    {
        $number = wa_number();

        // Awalan 62 ditampilkan sebagai 0
        if (str_starts_with($number, '62')) {
            return '0'.substr($number, 2);
        }

        return $number;
    }
}

if (! function_exists('site_value')) {
    /** Nilai pengaturan dari database; bila kosong memakai data bawaan di config/site.php. */
    function site_value(?object $site, string $key): ?string
    {
        $value = $site?->{$key} ?? null;

        return filled($value) ? (string) $value : config('site.'.$key);
    }
}
