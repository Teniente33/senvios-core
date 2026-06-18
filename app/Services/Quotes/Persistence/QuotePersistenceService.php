<?php

namespace App\Services\Quotes\Persistence;

use App\Models\Quote;
use App\Models\QuoteResult;
use App\DTOs\QuoteRequestDTO;
use Illuminate\Support\Str;

class QuotePersistenceService
{
    public function store(
        QuoteRequestDTO $request,
        array $results
    ): Quote {

        $quote = Quote::create([

            'quote_number' => 'QT-' . now()->format('YmdHis'),

            'user_id' => auth()->id(),

            'origin_postal_code'
            => $request->originPostalCode,

            'destination_postal_code'
            => $request->destinationPostalCode,

            'weight'
            => $request->weight,

            'length'
            => $request->length,

            'width'
            => $request->width,

            'height'
            => $request->height,

            'status'
            => 'completed'
        ]);

        foreach ($results as $result) {

            QuoteResult::create([

                'quote_id'
                => $quote->id,

                'carrier_id'
                => $result->carrierId,

                'carrier_code'
                => $result->carrier,

                'service_code'
                => $result->serviceCode,

                'service_name'
                => $result->service,

                'cost'
                => $result->cost,

                'markup'
                => $result->salePrice
                    - $result->cost,

                'sale_price'
                => $result->salePrice,

                'currency'
                => $result->currency,

                'delivery_days'
                => $result->deliveryDays,

                'raw_response'
                => $result->metadata,
            ]);
        }

        return $quote;
    }
}
