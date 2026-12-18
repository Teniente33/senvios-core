<?php

namespace App\Services\Carriers;

use App\Models\CarrierAccount;
use App\Services\Carriers\Contracts\CarrierInterface;
use App\Services\Carriers\Drivers\DHLDriver;
use App\Services\Carriers\Drivers\FedExDriver;
use App\Services\Carriers\Drivers\UPSDriver;
use App\Services\Carriers\Drivers\ZRDriver;

/**
 * Cotiza con todas las cuentas de paquetería activas y devuelve los
 * resultados ordenados del mejor precio al mayor.
 */
class CarrierManager
{
    protected array $drivers = [
        '123vuela' => ZRDriver::class,
        'fedex' => FedExDriver::class,
        'dhl' => DHLDriver::class,
        'ups' => UPSDriver::class,
    ];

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
        $class = $this->drivers[$account->carrier] ?? null;

        return $class ? new $class($account) : null;
    }

    protected function sortQuotes(array $quotes): array
    {
        usort($quotes, function ($a, $b) {
            return $a->price <=> $b->price;
        });

        return $quotes;
    }
}
