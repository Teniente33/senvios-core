<?php

namespace App\Services\Quotes;

use App\DTOs\QuoteRequestDTO;
use App\Services\Carriers\CarrierManager;

class QuoteAggregatorService
{
    public function __construct(
        protected CarrierManager $carrierManager,
        protected PricingEngineService $pricingEngine
    ) {
    }

    public function quote(
        QuoteRequestDTO $request
    ): array {

        $results = $this->carrierManager->quote([
            'origin_postal_code'      => $request->originPostalCode,
            'destination_postal_code' => $request->destinationPostalCode,
            'weight'                  => $request->weight,
            'length'                  => $request->length,
            'width'                   => $request->width,
            'height'                  => $request->height,
        ]);

        foreach ($results as $result) {

            $result->salePrice = $this->pricingEngine->calculate(
                $result->cost
            );
        }

        return $results;
    }
}
