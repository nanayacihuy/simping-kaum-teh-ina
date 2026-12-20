<?php

use App\Http\Middleware\CheckRole;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\PostTooLargeException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias(['role' => CheckRole::class]);
        $middleware->redirectUsersTo(fn () => route('admin.dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Upload melebihi post_max_size php.ini → kembali ke form dengan pesan jelas (bukan halaman 413).
        $exceptions->render(function (PostTooLargeException $e, $request) {
            $mb = round(upload_limit_kb() / 1024, 1);

            return redirect()->back()->withErrors([
                'upload' => "Ukuran file terlalu besar. Maksimal {$mb} MB per foto (periksa post_max_size dan upload_max_filesize di php.ini).",
            ]);
        });
    })->create();
