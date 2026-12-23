<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
        then: function () {
            Route::middleware('web')->group(base_path('routes/admin.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware) {
        //Redirect guest ke Login admin
        $middleware->redirectGuestsTo('/webgo/login');
        //Redirect user yang sudah login
        $middleware->redirectUsersTo('/webgo/dashboard');
        //Daftarkan alias middleware
        $middleware->alias([
            'superadmin' => \App\Http\Middleware\EnsureSuperadmin::class,
            'impersonation.timeout' => \App\Http\Middleware\ImpersonationTimeout::class,
        ]);

        //Terapkan pengecekan timeout impersonasi ke grup web yang dilindungi auth
        $middleware->appendToGroup('web', \App\Http\Middleware\SetPublicLocale::class);
        $middleware->appendToGroup('web', \App\Http\Middleware\ImpersonationTimeout::class);
        $middleware->appendToGroup('web', \App\Http\Middleware\RecordVisitorLog::class);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();