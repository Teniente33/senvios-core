<?php

namespace App\Providers;

use App\Services\Payments\Contracts\PaymentGateway;
use App\Services\Payments\StpGateway;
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
        //
    }
}
