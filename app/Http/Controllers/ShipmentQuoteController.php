<?php

namespace App\Http\Controllers;

use App\Models\Quote;
use App\Services\Carriers\CarrierManager;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ShipmentQuoteController extends Controller
{
    public function calculate(Request $request, CarrierManager $manager): JsonResponse
    {
        $data = $request->validate([
            'origin_country' => ['required', 'string', 'max:2'],
            'origin_zip' => ['required', 'string', 'max:10'],
            'destination_country' => ['required', 'string', 'max:2'],
            'destination_zip' => ['required', 'string', 'max:10'],
            'weight' => ['required', 'numeric', 'min:0.1', 'max:500'],
            'length' => ['nullable', 'numeric', 'min:1', 'max:270'],
            'width' => ['nullable', 'numeric', 'min:1', 'max:270'],
            'height' => ['nullable', 'numeric', 'min:1', 'max:270'],
            'declared_value' => ['nullable', 'numeric', 'min:0'],
        ]);

        $results = $manager->quote($data);

        $results = array_map(function ($q) {
            return [
                'carrier' => $q->carrier,
                'service' => $q->service,
                'mode' => $q->mode,
                'eta' => $q->delivery_time,
                'eta_hours' => $q->eta_hours,
                'sla' => $q->sla,
                'price' => (float) $q->price,
                'currency' => $q->currency,
                'badge' => $q->badge,
                'badgeType' => $q->badge_type,
                'logoClass' => $q->logo_class,
            ];
        }, $results);

        $quote = null;

        if (count($results) > 0) {
            try {
                $cheapest = collect($results)->sortBy('price')->first();

                $quote = Quote::create([
                    'quote_number' => 'QT-'.now()->format('Ymd').'-'.strtoupper(Str::random(5)),
                    'user_id' => $request->user()?->id,
                    'origin_postal_code' => $data['origin_zip'],
                    'destination_postal_code' => $data['destination_zip'],
                    'weight' => $data['weight'],
                    'length' => $data['length'] ?? 0,
                    'width' => $data['width'] ?? 0,
                    'height' => $data['height'] ?? 0,
                    'subtotal' => $cheapest['price'] / 1.16,
                    'fuel_charge' => $cheapest['price'] - ($cheapest['price'] / 1.16),
                    'extended_zone_charge' => 0,
                    'total' => $cheapest['price'],
                    'carrier' => $cheapest['carrier'],
                    'status' => 'calculated',
                    'carrier_response' => $results,
                ]);
            } catch (\Throwable $e) {
                Log::error('No se pudo guardar la cotización: '.$e->getMessage());
            }
        }

        return response()->json([
            'success' => true,
            'quote_number' => $quote?->quote_number,
            'results' => $results,
        ]);
    }
}
