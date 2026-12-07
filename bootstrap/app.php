<?php

use App\Http\Middleware\CekPeran;
use App\Http\Middleware\HeaderKeamanan;
use App\Http\Middleware\WajibGantiSandi;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void { // # konfigurasi middleware untuk aplikasi
        $middleware->alias([ // # alias untuk middleware
            'peran' => CekPeran::class, // ## alias untuk middleware cek peran, digunakan untuk membatasi akses halaman berdasarkan peran user
        ]);

        $middleware->append(HeaderKeamanan::class);
        $middleware->trustHosts(subdomains: false);
        $middleware->web(append: [WajibGantiSandi::class]);

        $middleware->redirectGuestsTo(fn () => route('masuk')); // ## redirect user yang belum login ke halaman login
        $middleware->redirectUsersTo(fn ($request) => $request->user()->halamanAwal()); // ## redirect user yang sudah login ke halaman awal sesuai perannya
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
