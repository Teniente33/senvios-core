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

        $quotes = $this->carrierManager->quote(
            $request
        );

        /*
        |--------------------------------------------------------------------------
        | Temporal
        |--------------------------------------------------------------------------
        | Después leeremos de pricing_settings
        | y rate_tiers
        */

        $factor = 1.90;

        $rateTier = 'C';

        $zone = 'E';

        foreach ($quotes as $quote) {

            $pricing =
                $this->pricingEngine->calculate(

                    carrierCost: $quote->cost,

                    factor: $factor,

                    rateTier: $rateTier,

                    zone: $zone
                );

            $quote->salePrice =
                $pricing->total;

            $quote->metadata['pricing'] =
                $pricing;
        }

        usort(
            $quotes,
            fn($a, $b)
            => $a->salePrice <=> $b->salePrice
        );

        return $quotes;
    }
}
