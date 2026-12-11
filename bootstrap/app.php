
<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
        ]);

        // Razorpay ka server webhook bhejta hai, uske paas CSRF token nahi hota (signature se verify hota hai)
        $middleware->validateCsrfTokens(except: ['razorpay/webhook']);

        // Login wale user ko /login, /register pe jaane se rokna (guest middleware)
        $middleware->redirectUsersTo(fn () => route('my.account'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
