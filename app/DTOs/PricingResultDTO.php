<?php

namespace App\DTOs;

class PricingResultDTO
{
    public function __construct(

        public float $carrierCost,

        public float $fuel,

        public float $handling,

        public float $includedInsurance,

        public float $insurance,

        public float $commercialFactor,

        public float $extendedZone,

        public float $packaging,

        public float $documentation,

        public float $usdConversion,

        public float $spread,

        public float $subtotal,

        public float $tax,

        public float $total,

        public float $profit,

        public string $rateTier,

        public string $zone,

    ) {
    }
}
