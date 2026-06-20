<?php

namespace App\Services\Carriers\Drivers;

use App\DTOs\QuoteRequestDTO;
use App\DTOs\QuoteResultDTO;
use App\Services\Carriers\Contracts\CarrierInterface;

class FedExDriver implements CarrierInterface
{
    public function quote(
        QuoteRequestDTO $request
    ): array {

        return [

            new QuoteResultDTO(

                carrierId: 3,

                carrier: 'FedEx',

                providerId: null,

                provider: 'Direct',

                serviceCode: 'PRIORITY_OVERNIGHT',

                service: 'Priority Overnight',

                cost: 490,

                salePrice: 490,

                deliveryDays: 1,

                currency: 'MXN',

                badge: 'Premium',

                logo: 'fedex.png',

                metadata: []
            )
        ];
    }

    public function createShipment(
        array $payload
    ): array {

        return [];
    }

    public function track(
        string $trackingNumber
    ): array {

        return [];
    }
}
