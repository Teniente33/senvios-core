<?php

namespace App\Services\Quotes\Persistence;

use App\DTOs\QuoteRequestDTO;
use App\Models\Quote;
use App\Models\QuoteResult;

class QuotePersistenceService
{
    public function store(QuoteRequestDTO $request, array $results): Quote
    {
        $quote = Quote::create([
            'quote_number' => 'QT-' . now()->format('YmdHis'),
            'user_id' => auth()->id(),
            'origin_postal_code' => $request->originPostalCode,
            'destination_postal_code' => $request->destinationPostalCode,
            'weight' => $request->weight,
            'length' => $request->length,
            'width' => $request->width,
            'height' => $request->height,
            'status' => 'completed',
        ]);

        foreach ($results as $result) {
            QuoteResult::create([
                'quote_id' => $quote->id,
                'carrier' => $result->carrier,
                'service' => $result->service,
                'delivery_days' => $result->deliveryDays,
                'carrier_cost' => $result->cost,
                'commercial_factor' => $this->factor($result),
                'final_price' => $result->salePrice,
                'currency' => $result->currency,
                'raw_response' => $result->metadata,
            ]);
        }

        return $quote->load('results');
    }

    private function factor(object $result): float
    {
        if ($result->cost <= 0) {
            return 1;
        }

        return round($result->salePrice / $result->cost, 4);
    }
}
