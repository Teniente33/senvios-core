<?php

namespace App\Providers;

use App\Services\Payments\Contracts\PaymentGateway;
use App\Services\Payments\StpGateway;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(PaymentGateway::class, StpGateway::class);

        // Registro unico de proveedores del motor de paqueterias: permite
        // agregar adaptadores en tiempo de ejecucion sin tocar el nucleo.
        $this->app->singleton(\App\Services\Carriers\Engine\AdapterFactory::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Límite de la API de consumo: 60 peticiones por minuto por API key.
        RateLimiter::for('api-key', function (Request $request) {
            $token = trim((string) ($request->bearerToken() ?: $request->header('X-API-Key', '')));

            return Limit::perMinute(60)->by($token !== '' ? hash('sha256', $token) : $request->ip());
        });
    }
}
