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
        // $site tersedia di SEMUA view (halaman, partial, layout) sehingga tidak ada "Undefined variable".
        // Query dijalankan sekali per request.
        $site = null;

        View::composer('*', function (ViewContract $view) use (&$site): void {
            $site ??= Setting::first() ?? new Setting(['company_name' => 'Simping Kaum Teh Ina']);
            $view->with('site', $site);
        });
    }
}
