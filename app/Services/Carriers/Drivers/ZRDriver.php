<?php

namespace App\Services\Carriers\Drivers;

use Illuminate\Support\Facades\Http;

class ZRDriver
{
    public function quote(array $payload): array
    {
        $response = Http::withToken(
            env('ZR_API_KEY')
        )->post(
            env('ZR_API_URL') . '/quotations',
            [
                'origin'       => $payload['origin_zip'],
                'destination'  => $payload['destination_zip'],
                'weight'       => (int) $payload['weight'],
                'length'       => (int) $payload['length'],
                'width'        => (int) $payload['width'],
                'height'       => (int) $payload['height'],
                'packageType'  => 'box',
            ]
        );

        if (!$response->successful()) {

            throw new \Exception(
                'ZR Error: ' .
                $response->body()
            );

        }

        $json = $response->json();

        $results = [];

        foreach ($json['quotations'] ?? [] as $quote) {

            $results[] = [
                'carrier' => $quote['provider'],
                'service' => $quote['service'],
                'price'   => $quote['costCents'] / 100,
                'currency'=> $quote['currency'],
                'code'    => $quote['code'],
                'eta'     => $quote['description'],
                'quotation_id' => $quote['quotationId'],
            ];

        }

        return $results;
    }
}
