<?php

namespace App\DTOs;

class QuoteRequestDTO
{
    public function __construct(

        public string $originPostalCode,

        public string $destinationPostalCode,

        public float $weight,

        public float $length,

        public float $width,

        public float $height,

        public string $packageType,

        public ?float $declaredValue = null,

        public string $currency = 'MXN'

    ) {
    }
}
