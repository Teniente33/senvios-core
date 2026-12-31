<?php

namespace App\Http\Controllers\Api;

use App\Exceptions\InsufficientBalanceException;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\ShipmentDocumentController;
use App\Http\Requests\Shipments\StoreShipmentRequest;
use App\Models\CarrierAccount;
use App\Models\Pickup;
use App\Models\Quote;
use App\Models\Shipment;
use App\Services\Carriers\CarrierManager;
use App\Services\Carriers\SkydropxService;
use App\Services\Postal\PostalCodeService;
use App\Services\Wallet\WalletService;
use App\Support\LogisticsStatus;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

/**
 * API v1 para integradores (Migratio).
 *
 * Reutiliza la lógica de los controladores web: extiende ShipmentController
 * para usar sus ayudantes protegidos (cotización, SkydropX, guía) y delega
 * los documentos a ShipmentDocumentController.
 * Todas las respuestas usan el formato {ok, error?, errors?}.
 */
class MigratioApiController extends ShipmentController
{
    /**
     * GET /api/v1/me
     */
    public function me(Request $request): JsonResponse
    {
        $user = $request->user();
        $wallet = $user->wallet;

        return response()->json([
            'ok' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'company' => $user->company,
            ],
            'wallet' => [
                'balance' => (float) ($wallet?->balance ?? 0),
                'currency' => $wallet?->currency ?? 'MXN',
            ],
            'limits' => [
                'requests_per_minute' => 60,
            ],
        ]);
    }

    /**
     * GET /api/v1/postal-codes/{cp}
     */
    public function postalCode(Request $request, string $cp, PostalCodeService $service): JsonResponse
    {
        $country = strtoupper(trim((string) $request->query('country', 'MX'))) ?: 'MX';
        $result = $service->lookup(trim($cp), $country);

        if (! $result) {
            return $this->fail('Código postal no encontrado.', 404);
        }

        return response()->json(['ok' => true] + $result);
    }

    /**
     * POST /api/v1/quotes
     */
    public function storeQuote(Request $request, CarrierManager $manager): JsonResponse
    {
        $validator = Validator::make($request->all(), [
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
        ]);

        if ($validator->fails()) {
            return $this->validationError($validator);
        }

        $data = $validator->validated();

        if (isset($data['total_weight']) && $data['total_weight'] !== null) {
            $data['weight'] = $data['total_weight'];
        }

        if (isset($data['total_declared_value']) && $data['total_declared_value'] !== null) {
            $data['declared_value'] = $data['total_declared_value'];
        }

        $sameCountry = strtoupper($data['origin_country']) === strtoupper($data['destination_country']);

        if ($data['shipment_type'] === 'nacional' && ! $sameCountry) {
            return $this->fail('Un envío nacional debe tener el mismo país en origen y destino.', 422, [
                'shipment_type' => ['Un envío nacional debe tener el mismo país en origen y destino.'],
            ]);
        }

        if ($data['shipment_type'] === 'internacional' && $sameCountry) {
            return $this->fail('Un envío internacional debe tener países distintos en origen y destino.', 422, [
                'shipment_type' => ['Un envío internacional debe tener países distintos en origen y destino.'],
            ]);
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
            'ok' => true,
            'quote_number' => $quote?->quote_number,
            'results' => $results,
            'errors' => $manager->errors(),
        ]);
    }

    /**
     * GET /api/v1/quotes/{quote_number}
     */
    public function showQuote(Request $request, string $quoteNumber): JsonResponse
    {
        $quote = Quote::where('quote_number', trim($quoteNumber))->first();

        if (! $quote) {
            return $this->fail('La cotización no existe.', 404);
        }

        if ($quote->user_id !== $request->user()->id) {
            return $this->fail('La cotización pertenece a otro usuario.', 403);
        }

        return response()->json([
            'ok' => true,
            'quote_number' => $quote->quote_number,
            'origin_postal_code' => $quote->origin_postal_code,
            'destination_postal_code' => $quote->destination_postal_code,
            'weight' => (float) $quote->weight,
            'length' => (float) $quote->length,
            'width' => (float) $quote->width,
            'height' => (float) $quote->height,
            'total' => (float) $quote->total,
            'carrier' => $quote->carrier,
            'status' => $quote->status,
            'results' => $quote->carrier_response ?? [],
            'created_at' => $quote->created_at?->toIso8601String(),
        ]);
    }

    /**
     * GET /api/v1/shipments
     */
    public function indexShipments(Request $request): JsonResponse
    {
        $user = $request->user();
        $query = Shipment::query()->where('user_id', $user->id);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('tracking_number', 'like', '%'.$search.'%')
                    ->orWhere('sender_name', 'like', '%'.$search.'%')
                    ->orWhere('receiver_name', 'like', '%'.$search.'%');
            });
        }
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        if ($from = $request->input('date_from')) {
            $query->whereDate('created_at', '>=', $from);
        }
        if ($to = $request->input('date_to')) {
            $query->whereDate('created_at', '<=', $to);
        }

        $query->orderByDesc('created_at');

        $perPage = (int) $request->input('per_page', 25);
        if (! in_array($perPage, [10, 25, 50, 100], true)) {
            $perPage = 25;
        }

        $page = max(1, (int) $request->input('page', 1));
        $total = (clone $query)->count();
        $lastPage = max(1, (int) ceil($total / $perPage));

        $shipments = $query->forPage($page, $perPage)->get();

        $baseUrl = $request->url();
        $linkFor = function (int $target) use ($request, $baseUrl, $perPage) {
            return $baseUrl.'?'.http_build_query(array_merge(
                $request->except('page'),
                ['page' => $target, 'per_page' => $perPage]
            ));
        };

        return response()->json([
            'ok' => true,
            'data' => $shipments->map(fn (Shipment $s) => [
                'id' => $s->id,
                'tracking_number' => $s->tracking_number,
                'status' => $s->status,
                'normalized_status' => LogisticsStatus::normalize($s->status),
                'service_name' => $s->service_name,
                'service_price' => $s->service_price !== null ? (float) $s->service_price : null,
                'sender_name' => $s->sender_name,
                'receiver_name' => $s->receiver_name,
                'created_at' => $s->created_at?->toIso8601String(),
            ])->values(),
            'meta' => [
                'page' => $page,
                'per_page' => $perPage,
                'total' => $total,
            ],
            'links' => [
                'next' => $page < $lastPage ? $linkFor($page + 1) : null,
                'prev' => $page > 1 ? $linkFor($page - 1) : null,
            ],
        ]);
    }

    /**
     * POST /api/v1/shipments
     */
    public function storeShipment(Request $request, WalletService $wallets): JsonResponse
    {
        $idempotencyKey = trim((string) $request->header('Idempotency-Key', ''));

        if ($idempotencyKey !== '') {
            $previous = Cache::get($this->idempotencyCacheKey($request, 'shipments', $idempotencyKey));

            if ($previous) {
                return response()->json([
                    'ok' => false,
                    'error' => 'Ya existe un envío creado con esta Idempotency-Key.',
                    'resource' => $previous,
                ], 409);
            }
        }

        $rules = array_merge((new StoreShipmentRequest())->rules(), [
            'quote_number' => ['required', 'string', 'max:50'],
            'service_carrier' => ['required', 'string', 'max:255'],
            'service_name' => ['required', 'string', 'max:255'],
        ]);

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return $this->validationError($validator);
        }

        $data = $validator->validated();
        $user = $request->user();

        $quote = $this->resolveQuoteForShipment(
            $user,
            (string) $data['quote_number'],
            (string) $data['service_carrier'],
            (string) $data['service_name']
        );

        if (! $quote) {
            if (Quote::where('quote_number', trim((string) $data['quote_number']))->exists()) {
                return $this->fail('La cotización pertenece a otro usuario.', 403);
            }

            return $this->fail('La cotización no existe o no te pertenece. Vuelve a cotizar.', 422, [
                'quote_number' => ['La cotización no existe o no te pertenece. Vuelve a cotizar.'],
            ]);
        }

        $chosen = $this->findServiceInQuote(
            $quote,
            (string) $data['service_carrier'],
            (string) $data['service_name']
        );

        if (! $chosen) {
            return $this->fail('El servicio elegido no está en la cotización. Vuelve a cotizar.', 422, [
                'service_name' => ['El servicio elegido no está en la cotización. Vuelve a cotizar.'],
            ]);
        }

        $data['user_id'] = $user->id;
        $data['quote_id'] = $quote->id;
        $data['service_name'] = $chosen['carrier'].' - '.$chosen['service'];
        $data['service_price'] = (float) $chosen['price'];
        $data['insured'] = $request->boolean('insured');

        unset($data['quote_number'], $data['service_carrier'], $data['shipment_type']);

        $data['tracking_number'] = $this->generateTrackingNumber();
        $data['status'] = 'pending';

        $controlFields = [
            'save_sender', 'update_sender', 'sender_address_id',
            'save_receiver', 'update_receiver', 'receiver_address_id',
            'save_package', 'update_package', 'package_id',
        ];

        $shipmentData = collect($data)->except($controlFields)->all();
        $price = (float) $shipmentData['service_price'];

        if ($this->isSkydropxQuoteOption($chosen)) {
            try {
                $skydropx = $this->createSkydropxShipment($chosen, $shipmentData);
            } catch (\Throwable $e) {
                logger()->error('Skydropx no pudo crear el envío: '.$e->getMessage());

                return $this->fail('Skydropx no pudo crear el envío: '.$e->getMessage(), 502, [
                    'service_name' => ['Skydropx no pudo crear el envío: '.$e->getMessage()],
                ]);
            }

            $shipmentData['provider_shipment_id'] = ($skydropx['id'] ?? '') !== '' ? $skydropx['id'] : null;
            $shipmentData['master_tracking_number'] = $skydropx['master_tracking_number'] ?? null;
            $shipmentData['label_url'] = $skydropx['label_url'] ?? null;
            $shipmentData['tracking_url'] = $skydropx['tracking_url_provider'] ?? null;

            if (! empty($skydropx['tracking_number'])) {
                $shipmentData['tracking_number'] = $skydropx['tracking_number'];
            }
        }

        try {
            $shipment = DB::transaction(function () use ($shipmentData, $price, $wallets, $user) {
                $shipment = Shipment::create($shipmentData);

                $shipment->events()->create([
                    'status' => 'pending',
                    'description' => 'Envío creado. Guía generada y pendiente de recolección.',
                    'location' => trim(($shipment->sender_city ?? '').' '.($shipment->sender_state ?? '')) ?: null,
                    'event_date' => now(),
                ]);

                if ($price > 0) {
                    $wallets->debit(
                        $user,
                        $price,
                        'Envío '.$shipment->tracking_number.($shipment->service_name ? ' · '.$shipment->service_name : ''),
                        ['shipment_id' => $shipment->id, 'tracking_number' => $shipment->tracking_number],
                        $shipment->id
                    );
                }

                return $shipment;
            });
        } catch (InsufficientBalanceException $e) {
            return response()->json([
                'ok' => false,
                'error' => 'Saldo insuficiente: necesitas $'.number_format($e->required, 2).' MXN y tienes $'.number_format($e->available, 2).' MXN.',
                'required' => $e->required,
                'available' => $e->available,
            ], 402);
        }

        $tracking = $shipment->tracking_number;

        $response = [
            'ok' => true,
            'shipment' => [
                'id' => $shipment->id,
                'tracking_number' => $tracking,
                'status' => $shipment->status,
                'normalized_status' => LogisticsStatus::normalize($shipment->status),
                'service_name' => $shipment->service_name,
                'service_price' => (float) $shipment->service_price,
                'label_url' => $shipment->label_url,
                'tracking_url' => $shipment->tracking_url,
                'created_at' => $shipment->created_at?->toIso8601String(),
            ],
            'documents' => [
                'label' => '/api/v1/shipments/'.$tracking.'/label',
                'guia' => '/api/v1/shipments/'.$tracking.'/guia',
                'ticket_envio' => '/api/v1/shipments/'.$tracking.'/ticket-envio',
            ],
        ];

        if ($idempotencyKey !== '') {
            Cache::put(
                $this->idempotencyCacheKey($request, 'shipments', $idempotencyKey),
                ['type' => 'shipment', 'id' => $shipment->id, 'tracking_number' => $tracking],
                now()->addDay()
            );
        }

        return response()->json($response, 201);
    }

    /**
     * GET /api/v1/shipments/{tracking}
     */
    public function showShipment(Request $request, string $tracking): JsonResponse
    {
        $shipment = $this->findShipment($tracking);

        if (! $shipment) {
            return $this->fail('El envío no existe.', 404);
        }

        if ($shipment->user_id !== $request->user()->id) {
            return $this->fail('El envío pertenece a otro usuario.', 403);
        }

        $payload = [
            'ok' => true,
            'shipment' => $this->shipmentDetail($shipment),
        ];

        if (in_array('events', explode(',', (string) $request->query('include', '')), true)) {
            $payload['events'] = $this->shipmentEvents($shipment);
        }

        return response()->json($payload);
    }

    /**
     * GET /api/v1/tracking/{tracking}
     */
    public function tracking(Request $request, string $tracking): JsonResponse
    {
        $number = strtoupper(trim($tracking));
        $shipment = Shipment::where('tracking_number', $number)->with('events')->first();

        if (! $shipment) {
            return $this->fail('No se encontró un envío con esa guía.', 404);
        }

        if ($shipment->user_id !== $request->user()->id) {
            return $this->fail('El envío pertenece a otro usuario.', 403);
        }

        $events = $shipment->events->sortByDesc('event_date')->values();

        return response()->json([
            'ok' => true,
            'shipment' => [
                'tracking_number' => $shipment->tracking_number,
                'status' => $shipment->status,
                'normalized_status' => LogisticsStatus::normalize($shipment->status),
                'status_label' => LogisticsStatus::label($shipment->status),
                'service_name' => $shipment->service_name,
                'service_price' => $shipment->service_price,
                'sender_city' => $shipment->sender_city,
                'sender_state' => $shipment->sender_state,
                'receiver_city' => $shipment->receiver_city,
                'receiver_state' => $shipment->receiver_state,
                'created_at' => $shipment->created_at?->toDateTimeString(),
                'last_synced_at' => $shipment->last_synced_at?->toDateTimeString(),
            ],
            'events' => $events->map(fn ($e) => [
                'status' => $e->status,
                'normalized_status' => $e->normalized_status ?: LogisticsStatus::normalize($e->status),
                'status_label' => LogisticsStatus::label($e->normalized_status ?: $e->status),
                'description' => $e->description,
                'original_description' => $e->original_description,
                'location' => $e->location,
                'city' => $e->city,
                'province' => $e->province,
                'country' => $e->country,
                'logistics_center' => $e->logistics_center,
                'source' => $e->source,
                'event_date' => $e->event_date?->toDateTimeString(),
            ])->values(),
        ]);
    }

    /**
     * GET /api/v1/shipments/{tracking}/label
     */
    public function label(Request $request, string $tracking)
    {
        $shipment = $this->findShipment($tracking);

        if (! $shipment) {
            return $this->fail('El envío no existe.', 404);
        }

        if ($shipment->user_id !== $request->user()->id) {
            return $this->fail('El envío pertenece a otro usuario.', 403);
        }

        if (filled($shipment->label_url)) {
            return response()->json(['ok' => true, 'url' => $shipment->label_url]);
        }

        // Senvios y Pullman usan la etiqueta 4x6 propia (PDF).
        if ($shipment->usesOwnCarrierLabel()) {
            return app(ShipmentDocumentController::class)->etiqueta($request, $shipment);
        }

        if (! str_contains(mb_strtolower((string) $shipment->service_name), 'skydropx')
            || blank($shipment->provider_shipment_id)) {
            return $this->fail('La etiqueta no está disponible para este envío.', 404);
        }

        $account = CarrierAccount::where('carrier', 'skydropx')->where('is_active', true)->first();

        if (! $account) {
            return $this->fail('No hay una cuenta Skydropx activa.', 404);
        }

        try {
            $url = (new SkydropxService($account))->fetchLabelUrl((string) $shipment->provider_shipment_id);
        } catch (\Throwable $e) {
            logger()->warning('SkydropX: no se pudo obtener la etiqueta del envío '.$shipment->id.': '.$e->getMessage());
            $url = null;
        }

        if (blank($url)) {
            return $this->fail('La etiqueta aún no está disponible en la paquetería. Intenta de nuevo en unos minutos.', 409);
        }

        $shipment->forceFill(['label_url' => $url])->save();

        return response()->json(['ok' => true, 'url' => $url]);
    }

    /**
     * GET /api/v1/shipments/{tracking}/guia
     */
    public function guia(Request $request, string $tracking)
    {
        $shipment = $this->findShipment($tracking);

        if (! $shipment) {
            return $this->fail('El envío no existe.', 404);
        }

        if ($shipment->user_id !== $request->user()->id) {
            return $this->fail('El envío pertenece a otro usuario.', 403);
        }

        return app(ShipmentDocumentController::class)->guia($request, $shipment);
    }

    /**
     * POST /api/v1/pickups
     */
    public function storePickup(Request $request): JsonResponse
    {
        $idempotencyKey = trim((string) $request->header('Idempotency-Key', ''));

        if ($idempotencyKey !== '') {
            $previous = Cache::get($this->idempotencyCacheKey($request, 'pickups', $idempotencyKey));

            if ($previous) {
                return response()->json([
                    'ok' => false,
                    'error' => 'Ya existe una recolección creada con esta Idempotency-Key.',
                    'resource' => $previous,
                ], 409);
            }
        }

        $validator = Validator::make($request->all(), [
            'tracking_number' => ['nullable', 'string', 'max:50'],
            'shipment_id' => ['nullable', 'integer', 'exists:shipments,id'],
            'scheduled_date' => ['required', 'date', 'after_or_equal:today'],
            'preferred_time' => ['nullable', 'date_format:H:i'],
            'time_to' => ['nullable', 'date_format:H:i', 'after:preferred_time'],
            'street' => ['required', 'string', 'max:255'],
            'number' => ['nullable', 'string', 'max:50'],
            'postal_code' => ['required', 'string', 'max:10'],
            'colony' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'state' => ['required', 'string', 'max:255'],
            'contact_name' => ['required', 'string', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:40'],
            'multiple_packages' => ['nullable', 'boolean'],
            'packages' => ['required', 'integer', 'min:1', 'max:999'],
            'weight' => ['required', 'numeric', 'min:0.01', 'max:9999'],
            'references' => ['nullable', 'string', 'max:255'],
        ], [
            'time_to.after' => 'La hora final debe ser posterior a la hora inicial.',
        ]);

        if ($validator->fails()) {
            return $this->validationError($validator);
        }

        $data = $validator->validated();

        if (blank($data['tracking_number'] ?? null) && blank($data['shipment_id'] ?? null)) {
            return $this->fail('Indica tracking_number o shipment_id.', 422, [
                'tracking_number' => ['Indica tracking_number o shipment_id.'],
            ]);
        }

        $shipment = ! blank($data['tracking_number'] ?? null)
            ? Shipment::where('tracking_number', strtoupper(trim((string) $data['tracking_number'])))->first()
            : Shipment::find((int) $data['shipment_id']);

        if (! $shipment) {
            return $this->fail('El envío no existe.', 404);
        }

        if ($shipment->user_id !== $request->user()->id) {
            return $this->fail('El envío pertenece a otro usuario.', 403);
        }

        if (in_array(LogisticsStatus::normalize($shipment->status), ['delivered', 'in_transit', 'out_for_delivery', 'picked_up', 'cancelled', 'returned'], true)) {
            return $this->fail('Este envío ya está en tránsito o entregado. Elige un envío pendiente de recolección.', 422, [
                'tracking_number' => ['Este envío ya está en tránsito o entregado. Elige un envío pendiente de recolección.'],
            ]);
        }

        $multiple = (bool) ($data['multiple_packages'] ?? false);

        if ($multiple && (int) $data['packages'] < 2) {
            return $this->fail('Indica al menos 2 paquetes para una recolección con varios bultos.', 422, [
                'packages' => ['Indica al menos 2 paquetes para una recolección con varios bultos.'],
            ]);
        }

        $address = implode(', ', array_filter([
            trim($data['street'].(! empty($data['number']) ? ' '.$data['number'] : '')),
            $data['colony'] ? 'Col '.$data['colony'] : null,
            $data['city'],
            $data['state'],
            $data['postal_code'] ? 'CP '.$data['postal_code'] : null,
        ]));

        $pickup = Pickup::create([
            'user_id' => $request->user()->id,
            'shipment_id' => $shipment->id,
            'scheduled_date' => $data['scheduled_date'],
            'preferred_time' => $data['preferred_time'] ?? null,
            'time_to' => $data['time_to'] ?? null,
            'address' => $address,
            'contact_name' => $data['contact_name'],
            'contact_phone' => $data['contact_phone'] ?? null,
            'packages' => $multiple ? (int) $data['packages'] : 1,
            'multiple_packages' => $multiple,
            'weight' => $data['weight'],
            'references' => $data['references'] ?? null,
            'status' => 'scheduled',
        ]);

        $resource = ['type' => 'pickup', 'id' => $pickup->id, 'tracking_number' => $shipment->tracking_number];

        if ($idempotencyKey !== '') {
            Cache::put(
                $this->idempotencyCacheKey($request, 'pickups', $idempotencyKey),
                $resource,
                now()->addDay()
            );
        }

        return response()->json([
            'ok' => true,
            'id' => $pickup->id,
            'status' => $pickup->status,
        ], 201);
    }

    /**
     * Busca un envío por número de guía o id numérico (sin validar dueño).
     */
    private function findShipment(string $tracking): ?Shipment
    {
        $value = trim($tracking);
        $shipment = Shipment::where('tracking_number', $value)->first();

        if (! $shipment && ctype_digit($value)) {
            $shipment = Shipment::find((int) $value);
        }

        return $shipment;
    }

    private function shipmentDetail(Shipment $shipment): array
    {
        return [
            'id' => $shipment->id,
            'tracking_number' => $shipment->tracking_number,
            'status' => $shipment->status,
            'normalized_status' => LogisticsStatus::normalize($shipment->status),
            'status_label' => LogisticsStatus::label($shipment->status),
            'service_name' => $shipment->service_name,
            'service_price' => $shipment->service_price !== null ? (float) $shipment->service_price : null,
            'sender_name' => $shipment->sender_name,
            'sender_company' => $shipment->sender_company,
            'sender_phone' => $shipment->sender_phone,
            'sender_email' => $shipment->sender_email,
            'sender_address' => $shipment->sender_address,
            'sender_colony' => $shipment->sender_colony,
            'sender_city' => $shipment->sender_city,
            'sender_state' => $shipment->sender_state,
            'sender_postal_code' => $shipment->sender_postal_code,
            'sender_country' => $shipment->sender_country,
            'receiver_name' => $shipment->receiver_name,
            'receiver_company' => $shipment->receiver_company,
            'receiver_phone' => $shipment->receiver_phone,
            'receiver_email' => $shipment->receiver_email,
            'receiver_address' => $shipment->receiver_address,
            'receiver_colony' => $shipment->receiver_colony,
            'receiver_city' => $shipment->receiver_city,
            'receiver_state' => $shipment->receiver_state,
            'receiver_postal_code' => $shipment->receiver_postal_code,
            'receiver_country' => $shipment->receiver_country,
            'receiver_delivery_type' => $shipment->receiver_delivery_type,
            'package_type' => $shipment->package_type,
            'package_content' => $shipment->package_content,
            'weight' => $shipment->weight !== null ? (float) $shipment->weight : null,
            'length' => $shipment->length !== null ? (float) $shipment->length : null,
            'width' => $shipment->width !== null ? (float) $shipment->width : null,
            'height' => $shipment->height !== null ? (float) $shipment->height : null,
            'declared_value' => $shipment->declared_value !== null ? (float) $shipment->declared_value : null,
            'insured' => (bool) $shipment->insured,
            'provider_shipment_id' => $shipment->provider_shipment_id,
            'master_tracking_number' => $shipment->master_tracking_number,
            'label_url' => $shipment->label_url,
            'tracking_url' => $shipment->tracking_url,
            'last_synced_at' => $shipment->last_synced_at?->toIso8601String(),
            'created_at' => $shipment->created_at?->toIso8601String(),
        ];
    }

    private function shipmentEvents(Shipment $shipment): array
    {
        return $shipment->events()->get()->map(fn ($e) => [
            'status' => $e->status,
            'normalized_status' => $e->normalized_status ?: LogisticsStatus::normalize($e->status),
            'status_label' => LogisticsStatus::label($e->normalized_status ?: $e->status),
            'description' => $e->description,
            'original_description' => $e->original_description,
            'location' => $e->location,
            'city' => $e->city,
            'province' => $e->province,
            'country' => $e->country,
            'logistics_center' => $e->logistics_center,
            'source' => $e->source,
            'event_date' => $e->event_date?->toDateTimeString(),
        ])->values()->all();
    }

    private function idempotencyCacheKey(Request $request, string $scope, string $key): string
    {
        return 'api_idempotency:'.$scope.':'.$request->user()->id.':'.sha1($key);
    }

    private function validationError(\Illuminate\Contracts\Validation\Validator $validator): JsonResponse
    {
        return $this->fail('Los datos no son válidos.', 422, $validator->errors()->toArray());
    }

    private function fail(string $message, int $status, array $errors = []): JsonResponse
    {
        $payload = [
            'ok' => false,
            'error' => $message,
        ];

        if ($errors) {
            $payload['errors'] = $errors;
        }

        return response()->json($payload, $status);
    }
}
