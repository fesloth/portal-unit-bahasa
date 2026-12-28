<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        /*
         * Vercel mengakhiri TLS di edge lalu meneruskan HTTP ke kontainer.
         * Tanpa ini seluruh URL absolut (link navigasi, @vite CSS/JS) tergenerasi
         * http:// → browser memblokirnya sebagai mixed content sehingga halaman
         * tampil polos tanpa styling dan Alpine.js tidak termuat. Trusted proxy di
         * bootstrap/app.php menangani X-Forwarded-Proto; forceScheme ini menjadi
         * pengaman kedua khusus lingkungan produksi (lokal tetap http).
         */
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
