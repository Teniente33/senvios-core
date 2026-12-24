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
            'shipment_type' => ['required', 'in:nacional,internacional'],
            'origin_country' => ['required', 'string', 'max:2'],
            'origin_zip' => ['required', 'string', 'max:10'],
            'destination_country' => ['required', 'string', 'max:2'],
            'destination_zip' => ['required', 'string', 'max:10'],
            'weight' => ['required', 'numeric', 'min:0.1', 'max:500'],
            'total_weight' => ['nullable', 'numeric', 'min:0.1', 'max:5000'],
            'total_declared_value' => ['nullable', 'numeric', 'min:0'],
            'package_type' => ['nullable', 'string', 'max:50'],
            'length' => ['nullable', 'numeric', 'min:1', 'max:270'],
            'width' => ['nullable', 'numeric', 'min:1', 'max:270'],
            'height' => ['nullable', 'numeric', 'min:1', 'max:270'],
            'declared_value' => ['nullable', 'numeric', 'min:0'],
            'delivery_type' => ['nullable', 'in:domicilio,sucursal'],
        ], [
            'shipment_type.required' => 'Selecciona el tipo de envío (Nacional o Internacional).',
        ]);

        if (isset($data['total_weight']) && $data['total_weight'] !== null) {
            $data['weight'] = $data['total_weight'];
        }

        if (isset($data['total_declared_value']) && $data['total_declared_value'] !== null) {
            $data['declared_value'] = $data['total_declared_value'];
        }

        $sameCountry = strtoupper($data['origin_country']) === strtoupper($data['destination_country']);

        if ($data['shipment_type'] === 'nacional' && ! $sameCountry) {
            return response()->json([
                'message' => 'Un envío nacional debe tener el mismo país en origen y destino.',
                'errors' => ['shipment_type' => ['Un envío nacional debe tener el mismo país en origen y destino.']],
            ], 422);
        }

        if ($data['shipment_type'] === 'internacional' && $sameCountry) {
            return response()->json([
                'message' => 'Un envío internacional debe tener países distintos en origen y destino.',
                'errors' => ['shipment_type' => ['Un envío internacional debe tener países distintos en origen y destino.']],
            ], 422);
        }

        $results = $manager->quote([
            'origin_country' => $data['origin_country'],
            'origin_zip' => $data['origin_zip'],
            'destination_country' => $data['destination_country'],
            'destination_zip' => $data['destination_zip'],
            'shipment_type' => $data['shipment_type'],
            'weight' => $data['weight'],
            'length' => $data['length'] ?? 0,
            'width' => $data['width'] ?? 0,
            'height' => $data['height'] ?? 0,
            'declared_value' => $data['declared_value'] ?? 0,
            'delivery_type' => $data['delivery_type'] ?? 'domicilio',
            'package_type' => $data['package_type'] ?? null,
        ]);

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
                'metadata' => $q->metadata,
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
            'errors' => $manager->errors(),
        ]);
    }
}
