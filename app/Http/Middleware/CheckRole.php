<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware = "penjaga pintu" yang dijalankan SEBELUM controller.
 * Tugasnya memastikan role user boleh membuka halaman yang diminta.
 *
 * Contoh di routes/web.php:
 *   role:admin          → hanya Admin
 *   role:admin,editor   → Admin atau Editor
 */
class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$allowedRoles): Response
    {
        // Ambil user yang sedang login.
        $user = $request->user();

        // Belum login → tolak (403 = akses ditolak).
        if ($user === null) {
            abort(403);
        }

        // Role user tidak ada di daftar yang diizinkan → tolak.
        if (! in_array($user->role, $allowedRoles, true)) {
            abort(403);
        }

        // Lolos pemeriksaan → lanjut ke controller.
        return $next($request);
    }
}
