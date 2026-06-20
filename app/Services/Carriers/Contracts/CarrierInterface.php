<?php

namespace App\Services\Carriers\Contracts;

use App\DTOs\QuoteRequestDTO;

interface CarrierInterface
{
    public function quote(
        QuoteRequestDTO $request
    ): array;

    public function createShipment(
        array $payload
    ): array;

    public function track(
        string $trackingNumber
    ): array;
}
