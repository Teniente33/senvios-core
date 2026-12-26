<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

use Spatie\Permission\Middleware\RoleMiddleware;

return Application::configure(basePath: dirname(__DIR__))

    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )

    ->withMiddleware(function (Middleware $middleware) {

        // Hostinger (y otros hostings compartidos) sirven la app detrás de un
        // proxy inverso que termina TLS. Confiar en él permite detectar HTTPS
        // correctamente y evitar cookies/formularios con URL http:// (419 en móvil).
        $middleware->trustProxies(at: env('TRUSTED_PROXIES', '*'));

        $middleware->alias([
            'role' => RoleMiddleware::class,
            'api.token' => \App\Http\Middleware\AuthenticateApiToken::class,
        ]);

        $middleware->validateCsrfTokens(except: [
            'webhooks/stp',
            'webhooks/paypal',
            'webhooks/mercadopago',
            'webhooks/stripe',
            'webhooks/carriers/*',
        ]);

    })

    ->withExceptions(function (Exceptions $exceptions) {
        //
    })

    ->create();
