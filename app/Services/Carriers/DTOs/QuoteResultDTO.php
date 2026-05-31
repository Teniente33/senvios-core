<?php

namespace App\Services\Carriers\DTOs;

class QuoteResultDTO
{
    public function __construct(

        public string $carrier,

        public string $service,

        public float $price,

        public string $delivery_time,

        public string $delivery_type,

        public ?string $badge = null,

        public ?string $logo = null,

        public array $metadata = []

    ) {}
}
