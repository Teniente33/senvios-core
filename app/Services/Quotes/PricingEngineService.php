<?php

namespace App\Services\Quotes;

use App\Models\PricingTier;

class PricingEngineService
{
    public function calculate(
        float $carrierCost,
        string $tierCode = 'B+'
    ): float {

        $tier = PricingTier::query()
            ->where('code', $tierCode)
            ->first();

        $factor = $tier?->factor ?? 1.75;

        return round(
            $carrierCost * $factor,
            2
        );
    }
}
