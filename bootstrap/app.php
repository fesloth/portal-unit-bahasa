<?php

use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

/*
 * Variabel environment tingkat sistem (Windows User) kadang menyimpan nilai placeholder
 * sisa konfigurasi Supabase, dan phpdotenv tidak menimpa env yang sudah ada sehingga
 * proyek gagal terkoneksi. Bersihkan hanya bila placeholder terdeteksi; lingkungan
 * pengujian (DB_CONNECTION=sqlite) sengaja tidak disentuh.
 */
if (str_contains((string) getenv('DB_HOST'), 'YOUR_SUPABASE') && getenv('DB_CONNECTION') !== 'sqlite') {
    foreach (['DB_CONNECTION', 'DB_HOST', 'DB_PORT', 'DB_DATABASE', 'DB_USERNAME', 'DB_PASSWORD', 'DB_URL'] as $staleDbEnv) {
        putenv($staleDbEnv);
        unset($_ENV[$staleDbEnv], $_SERVER[$staleDbEnv]);
    }
}

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => EnsureUserIsAdmin::class,
        ]);

        /*
         * Aplikasi berjalan di kontainer di belakang edge proxy Vercel, jadi
         * port lokal selalu HTTP. Percayai X-Forwarded-* agar Laravel membaca
         * skema HTTPS asli: request()->isSecure() benar dan seluruh URL yang
         * dihasilkan memakai https (termasuk cookie sesi & link navigasi).
         */
        $middleware->trustProxies(at: '*');

        $middleware->redirectGuestsTo('/login');
        $middleware->redirectUsersTo('/admin');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
