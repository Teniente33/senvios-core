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

        public array $metadata = [],

        public string $mode = 'Terrestre',

        public int $eta_hours = 48,

        public string $sla = '',

        public string $currency = 'MXN',

        public string $badge_type = 'best',

        public string $logo_class = 'logo-senvios'

    ) {}
}
