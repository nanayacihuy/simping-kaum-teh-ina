<?php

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

if (! function_exists('upload_limit_kb')) {
    /** Batas upload efektif (KB): terkecil antara aturan aplikasi (5 MB) dan php.ini. */
    function upload_limit_kb(int $appLimitKb = 5120): int
    {
        $toKb = static function (string $v): int {
            $v = trim($v);
            if ($v === '') {
                return PHP_INT_MAX;
            }
            $n = (int) $v;
            return match (strtolower(substr($v, -1))) {
                'g' => $n * 1024 * 1024,
                'm' => $n * 1024,
                'k' => $n,
                default => intdiv($n, 1024),
            };
        };

        $upload = $toKb((string) ini_get('upload_max_filesize'));
        $post = $toKb((string) ini_get('post_max_size'));

        return max(1, min($appLimitKb, $upload, $post));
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
        $n = wa_number();

        return str_starts_with($n, '62') ? '0'.substr($n, 2) : $n;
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
