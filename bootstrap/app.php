<?php

use App\Http\Middleware\CheckRole;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\PostTooLargeException;

// File ini mengatur dasar aplikasi: file rute, middleware, dan penanganan error.
return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Memberi nama pendek "role" untuk CheckRole, sehingga di rute cukup ditulis role:admin.
        $middleware->alias(['role' => CheckRole::class]);
        // User yang sudah login lalu membuka halaman khusus tamu (mis. /login) diarahkan ke dashboard.
        $middleware->redirectUsersTo(fn () => route('admin.dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Upload melebihi post_max_size php.ini → kembali ke form dengan pesan jelas (bukan halaman 413).
        $exceptions->render(function (PostTooLargeException $e, $request) {
            $maxSizeMb = round(upload_limit_kb() / 1024, 1);

            return redirect()->back()->withErrors([
                'upload' => "Ukuran file terlalu besar. Maksimal {$maxSizeMb} MB per foto (periksa post_max_size dan upload_max_filesize di php.ini).",
            ]);
        });
    })->create();
