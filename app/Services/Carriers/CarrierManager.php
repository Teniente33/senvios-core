<?php

namespace App\Services\Carriers;

use App\Services\Carriers\Drivers\ZRDriver;
use App\Services\Carriers\Drivers\FedExDriver;
use App\Services\Carriers\Drivers\DHLDriver;
use App\Services\Carriers\Drivers\UPSDriver;
use App\Services\Carriers\Drivers\EstafetaDriver;
use App\Services\Carriers\Drivers\PaquetexpressDriver;
use App\Services\Carriers\Drivers\CopaCargoDriver;
use App\Services\Carriers\Drivers\CopaCourierDriver;
class CarrierManager
{
    protected array $drivers = [];

    public function __construct()
    {
        $this->drivers = [

            new ZRDriver(),

            new FedexDriver(),

            new DHLDriver(),

            new EstafetaDriver(),

            new UPSDriver(),

            new PaquetexpressDriver(),

            new CopaCargoDriver(),

            new CopaCourierDriver(),

        ];
    }

    public function quote(array $payload): array
    {
        $results = [];

        foreach ($this->drivers as $driver) {

            try {

                $quotes = $driver->quote($payload);

                $results = array_merge($results, $quotes);

            } catch (\Exception $e) {

                logger()->error($e->getMessage());

            }

        }

        return $this->sortQuotes($results);
    }

    protected function sortQuotes(array $quotes): array
    {
        usort($quotes, function ($a, $b) {

            return ($a['price'] ?? 0)
                <=>
                ($b['price'] ?? 0);

        });

        return $quotes;
    }
}
