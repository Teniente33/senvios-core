<?php

namespace App\Services\Carriers\Drivers;

use App\DTOs\QuoteRequestDTO;
use App\DTOs\QuoteResultDTO;
use App\Services\Carriers\Contracts\CarrierInterface;
use App\Services\Integrations\ZR\ZRApiService;

class ZRDriver implements CarrierInterface
{
    public function quote(
        QuoteRequestDTO $request
    ): array {

        $zr = new ZRApiService(
            config('services.zr.api_key')
        );

        $response = $zr->createQuotation([

            'origin'      => $request->originPostalCode,

            'destination' => $request->destinationPostalCode,

            'weight'      => $request->weight,

            'length'      => $request->length,

            'width'       => $request->width,

            'height'      => $request->height,

            'packageType' => 'box',
        ]);

        logger()->info('ZR RESPONSE', $response);

        if (
            ! isset($response['success']) ||
            ! $response['success']
        ) {

            return [];
        }

        return collect(
            $response['data']['quotations']
        )
            ->map(function ($item) {

                return new QuoteResultDTO(

                    carrierId: null,

                    carrier:
                    $item['provider'] ?? 'Carrier',

                    providerId: 1,

                    provider: 'ZR',

                    serviceCode:
                    $item['quotationId'] ?? '',

                    service:
                    $item['service'] ?? '',

                    cost:
                    ($item['costCents'] ?? 0) / 100,

                    salePrice:
                    ($item['costCents'] ?? 0) / 100,

                    deliveryDays:
                    $this->extractDays(
                        $item['description'] ?? ''
                    ),

                    currency: 'MXN',

                    badge: null,

                    logo: null,

                    metadata: $item
                );

            })
            ->values()
            ->all();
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

    private function extractDays(
        string $description
    ): int {

        preg_match(
            '/(\d+)/',
            $description,
            $matches
        );

        return (int) ($matches[1] ?? 3);
    }
}
