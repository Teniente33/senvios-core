<?php

namespace App\Services\Carriers\Contracts;

interface CarrierInterface
{
    public function quote(array $payload): array;

    public function createShipment(array $payload): array;

    public function track(string $trackingNumber): array;
}







