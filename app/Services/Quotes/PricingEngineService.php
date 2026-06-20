<?php

namespace App\Services\Quotes;

use App\DTOs\PricingResultDTO;

class PricingEngineService
{
    public function calculate(
        float $carrierCost,
        float $factor,
        string $rateTier = 'C',
        string $zone = 'E'
    ): PricingResultDTO {

        $fuel = $carrierCost * 0.05;

        $handling = $carrierCost * 0.02;

        $includedInsurance = $carrierCost * 0.02;

        $insurance = $carrierCost * 0.05;

        $commercialFactor =
            ($carrierCost * $factor) - $carrierCost;

        $extendedZone = 1;

        $packaging = 15;

        $documentation = 17.31;

        $usdConversion = $carrierCost * 0.02;

        $spread = $carrierCost * 0.03;

        $subtotal =
            $carrierCost +
            $fuel +
            $handling +
            $includedInsurance +
            $insurance +
            $commercialFactor +
            $extendedZone +
            $packaging +
            $documentation +
            $usdConversion +
            $spread;

        $tax = $subtotal * 0.16;

        $total = $subtotal + $tax;

        $profit = $total - $carrierCost;

        return new PricingResultDTO(

            carrierCost: $carrierCost,

            fuel: $fuel,

            handling: $handling,

            includedInsurance: $includedInsurance,

            insurance: $insurance,

            commercialFactor: $commercialFactor,

            extendedZone: $extendedZone,

            packaging: $packaging,

            documentation: $documentation,

            usdConversion: $usdConversion,

            spread: $spread,

            subtotal: round($subtotal, 2),

            tax: round($tax, 2),

            total: round($total, 2),

            profit: round($profit, 2),

            rateTier: $rateTier,

            zone: $zone
        );
    }
}
