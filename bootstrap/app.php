<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        //api: __DIR__.'/../routes/api.php', // Tambahkan ini jika belum ada untuk API routes
        channels: __DIR__.'/../routes/channels.php', // Tambahkan ini jika belum ada untuk Laravel Broadcasting
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Daftarkan alias middleware Anda di sini
        $middleware->alias([
            'admin' => \App\Http\Middleware\EnsureUserIsAdmin::class,
            'alumni' => \App\Http\Middleware\EnsureUserIsAlumni::class,
            // Anda juga bisa menambahkan alias middleware lain dari Laravel Breeze di sini
            // atau jika Breeze sudah menambahkan, biarkan saja.
            // Contoh default Breeze:
            // 'auth' => \App\Http\Middleware\Authenticate::class,
            // 'verified' => \App\Http\Middleware\EnsureEmailIsVerified::class,
        ]);

        // Jika Anda menggunakan API routes, pastikan ada middleware Sanctum untuk API
        $middleware->api(prepend: [
             \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
        ]);

        // Ini adalah tempat Anda bisa menambahkan middleware global untuk grup 'web'
        // $middleware->web(append: [
        //     \App\Http\Middleware\TrustProxies::class,
        // ]);

    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();