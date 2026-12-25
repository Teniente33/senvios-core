<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessCarrierWebhook;
use App\Models\CarrierAccount;
use App\Models\CarrierWebhookEvent;
use App\Services\Carriers\Engine\AdapterFactory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Recepción de webhooks de paqueterías. Deshabilitado por defecto
 * (CARRIER_WEBHOOKS_ENABLED=false) hasta validar cada integración.
 */
class CarrierWebhookController extends Controller
{
    public function handle(Request $request, string $provider, AdapterFactory $factory): JsonResponse
    {
        if (! config('carriers.webhooks.enabled', false)) {
            abort(404);
        }

        $account = CarrierAccount::where('carrier', $provider)
            ->active()
            ->ordered()
            ->first();

        if (! $account) {
            abort(404);
        }

        $adapter = $factory->make($account);

        if (! $adapter) {
            abort(404);
        }

        if (! $adapter->verifyWebhook($request)) {
            Log::warning('Webhook de paquetería con firma inválida', ['provider' => $provider]);

            return response()->json(['ok' => false, 'message' => 'Firma inválida.'], 403);
        }

        $event = $adapter->parseWebhook($request);
        $externalId = $event['external_id'] ?? null;

        if (blank($externalId)) {
            $externalId = 'sha1:'.sha1($request->getContent());
        }

        $record = CarrierWebhookEvent::firstOrCreate(
            ['provider' => $provider, 'external_id' => (string) $externalId],
            [
                'carrier_account_id' => $account->id,
                'event_type' => $event['event_type'] ?? null,
                'tracking_number' => $event['tracking_number'] ?? null,
                'status' => 'received',
                'payload' => $event,
            ]
        );

        if ($record->wasRecentlyCreated) {
            ProcessCarrierWebhook::dispatch($record->id);
        }

        return response()->json(['ok' => true, 'status' => 'accepted']);
    }
}
