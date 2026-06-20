<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\DTOs\QuoteRequestDTO;
use App\Services\Quotes\QuoteAggregatorService;
use App\Services\Quotes\Persistence\QuotePersistenceService;

class ShipmentQuoteController extends Controller
{
    public function calculate(
        Request $request,
        QuoteAggregatorService $aggregator,
        QuotePersistenceService $persistence
    )

    {

        $quoteRequest = new QuoteRequestDTO(

            originPostalCode: $request->input('origin_zip'),

            destinationPostalCode: $request->input('destination_zip'),

            weight: (float) $request->input('weight'),

            length: (float) $request->input('length'),

            width: (float) $request->input('width'),

            height: (float) $request->input('height'),

            packageType: $request->input('package_type', 'package'),

            declaredValue: $request->input('declared_value'),

            currency: 'MXN'
        );

        $results = $aggregator->quote(
            $quoteRequest
        );

        $quote = $persistence->store(
            $quoteRequest,
            $results
        );

        $response = collect($results)
            ->map(function ($quoteResult) {

                return [

                    'carrier'   => $quoteResult->carrier,

                    'provider'  => $quoteResult->provider,

                    'service'   => $quoteResult->service,

                    'mode'      => 'Express',

                    'sla'       => $quoteResult->deliveryDays . ' día(s)',

                    'price'     => $quoteResult->salePrice,

                    'cost'      => $quoteResult->cost,

                    'currency'  => $quoteResult->currency,

                    'eta'       => $quoteResult->deliveryDays . ' día(s)',

                    'eta_hours' => $quoteResult->deliveryDays * 24,

                    'badge'     => $quoteResult->badge,

                    'badgeType' => 'best',

                    'logoClass' => match (strtolower($quoteResult->carrier)) {

                        'fedex'         => 'logo-fedex',

                        'dhl'           => 'logo-dhl',

                        'ups'           => 'logo-ups',

                        'estafeta'      => 'logo-estafeta',

                        'redpack'       => 'logo-redpack',

                        'paquetexpress' => 'logo-paq',

                        '123vuela'      => 'logo-vuela',

                        default         => 'logo-vuela',
                    },
                ];
            })
            ->values();

        return response()->json([

            'success'      => true,

            'quote_id'     => $quote->id,

            'quote_number' => $quote->quote_number,

            'results'      => $response,
        ]);
    }
}
