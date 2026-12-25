<?php

namespace App\Services\Carriers;

use App\Models\CarrierAccount;
use App\Services\Carriers\Contracts\CarrierInterface;
use App\Services\Carriers\Drivers\SkydropxDriver;
use App\Services\Carriers\Drivers\TariffDriver;

/**
 * Cotiza con todas las cuentas de paquetería activas y devuelve los
 * resultados ordenados del mejor precio al mayor.
 */
class CarrierManager
{
    /** @var array<int, array{carrier:string,type:string,message:string}> */
    protected array $errors = [];

    public function quote(array $payload): array
    {
        $results = [];
        $this->errors = [];

        // Motor Universal: solo se usa cuando CARRIER_ENGINE_ENABLED=true.
        // Asi el flujo actual queda intacto hasta validar cada integracion.
        if (config('carriers.engine.enabled', false)) {
            $engine = app(\App\Services\Carriers\Engine\CarrierIntegrationEngine::class);
            $results = $engine->quote($payload);
            $this->errors = $engine->errors();

            return $results;
        }

        foreach (CarrierAccount::active()->get() as $account) {
            $driver = $this->driverFor($account);

            if (! $driver) {
                continue;
            }

            try {
                $results = array_merge($results, $driver->quote($payload));
            } catch (\Throwable $e) {
                logger()->error('Cotización falló para '.$account->name.': '.$e->getMessage());

                $this->errors[] = [
                    'carrier' => $account->name,
                    'type' => $account->carrier,
                    'message' => $e->getMessage(),
                ];
            }
        }

        return $this->sortQuotes($results);
    }

    /**
     * Errores de paqueterías en la última cotización.
     *
     * @return array<int, array{carrier:string,type:string,message:string}>
     */
    public function errors(): array
    {
        return $this->errors;
    }

    protected function driverFor(CarrierAccount $account): ?CarrierInterface
    {
        if (! array_key_exists($account->carrier, CarrierAccount::CARRIERS)) {
            return null;
        }

        if ($account->carrier === 'skydropx') {
            return new SkydropxDriver($account);
        }

        return new TariffDriver($account);
    }

    protected function sortQuotes(array $quotes): array
    {
        usort($quotes, function ($a, $b) {
            return $a->price <=> $b->price;
        });

        return $quotes;
    }
}
