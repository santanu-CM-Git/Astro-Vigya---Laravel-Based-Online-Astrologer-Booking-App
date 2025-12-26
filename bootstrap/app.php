<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\AdminAuthenticationRedirect;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
        #new route page add.
        // then: function () {
        //     Route::namespace('Admin')
        //         // ->prefix('astrovigya')
        //         ->name('admin.')
        //         ->group(base_path('routes/admin.php'));
        // },

    )
    ->withMiddleware(function (Middleware $middleware) {
        #Global Middleware
        // $middleware->append(AdminAuthenticationRedirect::class);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
