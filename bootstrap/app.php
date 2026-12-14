<?php

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\ApprovedSellerMiddleware;
use App\Http\Middleware\RoleMiddleware;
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
        $middleware->alias([
            'admin' => AdminMiddleware::class,
            // Pemakaian: role:admin  atau  role:user  (user = semua akun non-admin)
            'role' => RoleMiddleware::class,
            // Penjual dengan UMKM berstatus Disetujui
            'penjual' => ApprovedSellerMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
