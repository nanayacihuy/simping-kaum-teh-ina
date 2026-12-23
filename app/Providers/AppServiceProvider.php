<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewContract;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Membuat variabel $site tersedia di SEMUA view.
        // $site disimpan agar database cukup dibaca sekali per request.
        $site = null;

        View::composer('*', function (ViewContract $view) use (&$site): void {
            if ($site === null) {
                // Jika tabel pengaturan kosong, pakai nama bawaan
                $site = Setting::first() ?? new Setting(['company_name' => 'Simping Kaum Teh Ina']);
            }

            $view->with('site', $site);
        });
    }
}
