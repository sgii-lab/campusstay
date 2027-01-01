<?php

use App\Http\Middleware\EnsureUserIsStudent;
use App\Http\Middleware\TrustHosts;
use App\Modules\Identity\Http\Middleware\EnsureAccountIsActive;
use App\Modules\Identity\Http\Middleware\NormaliseEmail;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\TrustHosts as BaseTrustHosts;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustHosts(subdomains: false);
        $middleware->replace(BaseTrustHosts::class, TrustHosts::class);

        // Ends a session when the password has since changed elsewhere.
        $middleware->authenticateSessions();

        $middleware->web(append: [
            EnsureAccountIsActive::class,
            NormaliseEmail::class,
        ]);

        $middleware->alias([
            'student' => EnsureUserIsStudent::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
