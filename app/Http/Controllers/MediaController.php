<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

/**
 * Menyajikan file upload dari disk "public" lewat /storage/{path}.
 *
 * Cadangan bila symbolic link public/storage belum ada (mis. ZIP diekstrak di Windows
 * atau `php artisan storage:link` belum dijalankan). Jika symlink aktif, web server
 * melayani file langsung dan route ini tidak pernah terpanggil.
 */
class MediaController extends Controller
{
    public function show(string $path): Response
    {
        $path = ltrim(str_replace('\\', '/', $path), '/');

        // Cegah path traversal.
        abort_if($path === '' || str_contains($path, '..') || str_contains($path, "\0"), 404);

        $disk = Storage::disk('public');
        abort_unless($disk->exists($path), 404);

        return $disk->response($path, null, [
            'Cache-Control' => 'public, max-age=31536000, immutable',
        ]);
    }
}
