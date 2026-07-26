<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL; // <-- 1. Tambah baris ini di atas

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // 2. Tambah kod ini di dalam boot() untuk paksa HTTPS di server
        if (app()->environment('production') || request()->header('x-forwarded-proto') == 'https') {
            URL::forceScheme('https');
        }
    }
}
