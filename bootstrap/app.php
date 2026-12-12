<?php

use App\Http\Middleware\IsAdmin;
use App\Http\Middleware\IsGuest;
use App\Http\Middleware\OnlyAdmin;
use App\Http\Middleware\IsPelanggan;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->validateCsrfTokens(except: [
            'http://127.0.0.1:8000/getFasilitashById',
            'http://127.0.0.1:8000/getKamarById',
            'http://127.0.0.1:8000/getFasilitasKamar',
            'http://127.0.0.1:8000/getFasilitasHotel',
        ]);
        $middleware->alias([
            'IsGuest' => IsGuest::class,
            'IsPelanggan' => IsPelanggan::class,
            'IsAdmin' => IsAdmin::class,
            'OnlyAdmin' => OnlyAdmin::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
