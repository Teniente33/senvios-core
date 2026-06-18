<?php

namespace App\DTOs;

class QuoteResultDTO
{
    public function __construct(

        public ?int $carrierId,

        public string $carrier,

        public ?int $providerId,

        public string $provider,

        public string $serviceCode,

        public string $service,

        public float $cost,

        public float $salePrice,

        public int $deliveryDays,

        public string $currency = 'MXN',

        public ?string $badge = null,

        public ?string $logo = null,

        public array $metadata = []

    ) {
    }
}
