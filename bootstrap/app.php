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
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
            'can.manage.bookings' => \App\Http\Middleware\EnsureUserCanManageBookings::class,
            'can.manage.customers' => \App\Http\Middleware\EnsureUserCanManageCustomers::class,
            'can.manage.services' => \App\Http\Middleware\EnsureUserCanManageServices::class,
            'can.manage.payments' => \App\Http\Middleware\EnsureUserCanManagePayments::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
