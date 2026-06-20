<?php

namespace App\Services\Carriers;

use App\DTOs\QuoteRequestDTO;
use App\Services\Carriers\Drivers\ZRDriver;
use App\Services\Carriers\Drivers\FedExDriver;

class CarrierManager
{
    protected array $drivers = [];

    public function __construct()
    {
        $this->drivers = [

            new ZRDriver(),

            new FedExDriver(),

        ];
    }

    public function quote(
        QuoteRequestDTO $request
    ): array {

        $results = [];

        foreach ($this->drivers as $driver) {

            try {

                $quotes =
                    $driver->quote($request);

                $results = array_merge(
                    $results,
                    $quotes
                );

            } catch (\Throwable $e) {

                logger()->error(
                    '[CarrierManager] ' .
                    $e->getMessage()
                );
            }
        }

        return $results;
    }
}
