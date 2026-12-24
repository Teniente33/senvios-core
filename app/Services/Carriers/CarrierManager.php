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
    public function quote(array $payload): array
    {
        $results = [];

        foreach (CarrierAccount::active()->get() as $account) {
            $driver = $this->driverFor($account);

            if (! $driver) {
                continue;
            }

            try {
                $results = array_merge($results, $driver->quote($payload));
            } catch (\Throwable $e) {
                logger()->error('Cotización falló para '.$account->name.': '.$e->getMessage());
            }
        }

        return $this->sortQuotes($results);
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
