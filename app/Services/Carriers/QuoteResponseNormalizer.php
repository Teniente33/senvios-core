<?php

namespace App\Services\Carriers;

use App\DTOs\QuoteResultDTO;

class QuoteResponseNormalizer
{
    public function normalizeZR(
        array $response
    ): QuoteResultDTO {

        return new QuoteResultDTO(

            carrierId: null,

            carrier: $response['carrier'] ?? 'ZR',

            providerId: 1,

            provider: 'ZR',

            serviceCode: $response['service'] ?? 'STD',

            service: $response['service'] ?? 'Servicio',

            cost: (float) ($response['price'] ?? 0),

            salePrice: 0,

            deliveryDays: 1,

            currency: 'MXN',

            badge: $response['badge'] ?? null,

            logo: $response['logo'] ?? null,

            metadata: $response
        );
    }
}
