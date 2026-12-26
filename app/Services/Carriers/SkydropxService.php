<?php

namespace App\Services\Carriers;

use App\Models\CarrierAccount;
use App\Services\Postal\PostalCodeService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Cliente de la API de SkydropX (OAuth2 client credentials, cotizaciones,
 * envíos y rastreo). Soporta ambiente sandbox y producción.
 *
 * Documentación: docs/SKYDROPX/INTEGRACION-SANDBOX.md
 */
class SkydropxService
{
    protected ?PostalCodeService $postal;

    public function __construct(protected ?CarrierAccount $account = null, protected ?string $mode = null)
    {
        $this->postal = app(PostalCodeService::class);
    }

    public function isSandbox(): bool
    {
        $mode = $this->mode ?? (string) config('services.skydropx.mode', 'sandbox');

        return strtolower($mode) !== 'production';
    }

    public function baseUrl(): string
    {
        $configured = trim((string) config('services.skydropx.base_url'));

        if ($configured !== '') {
            return rtrim($configured, '/');
        }

        return $this->isSandbox()
            ? 'https://sb-pro.skydropx.com/api/v1'
            : 'https://api-pro.skydropx.com/api/v1';
    }

    /**
     * Credenciales Client ID / Client Secret. Se toman de la cuenta del
     * administrador (api_key como "client_id:client_secret" o JSON) y si no
     * están, de las variables SKYDROPX_CLIENT_ID / SKYDROPX_CLIENT_SECRET.
     *
     * @return array{0:?string,1:?string}
     */
    public function credentials(): array
    {
        // 1) Credenciales estructuradas (client_id / client_secret).
        $clientId = $this->account?->credential('client_id');
        $clientSecret = $this->account?->credential('client_secret');

        if ($clientId !== null && $clientSecret !== null) {
            return [$clientId, $clientSecret];
        }

        // 2) Compatibilidad: api_key como JSON o "client_id:client_secret".
        $raw = trim((string) ($this->account?->api_key ?? ''));

        if ($raw !== '') {
            $decoded = json_decode($raw, true);
            if (is_array($decoded) && ! empty($decoded['client_id'])) {
                return [
                    (string) $decoded['client_id'],
                    isset($decoded['client_secret']) ? (string) $decoded['client_secret'] : null,
                ];
            }

            if (str_contains($raw, ':')) {
                [$id, $secret] = explode(':', $raw, 2);

                return [trim($id) ?: null, trim($secret) ?: null];
            }
        }

        // 3) Si solo client_id estructurado, combinar con secret de api_key/env.
        if ($clientId !== null) {
            $secret = $clientSecret ?? ($raw !== '' ? $raw : null);
            if ($secret === null) {
                $secret = trim((string) config('services.skydropx.client_secret')) ?: null;
            }
            return [$clientId, $secret];
        }

        $id = trim((string) config('services.skydropx.client_id'));
        $secret = trim((string) config('services.skydropx.client_secret'));

        return [$id !== '' ? $id : null, $secret !== '' ? $secret : null];
    }

    public function hasCredentials(): bool
    {
        [$id, $secret] = $this->credentials();

        return $id !== null && $secret !== null;
    }

    /**
     * Token Bearer vigente. Se guarda en caché por debajo de su expiración.
     */
    public function token(bool $refresh = false): string
    {
        [$clientId, $clientSecret] = $this->credentials();

        if ($clientId === null || $clientSecret === null) {
            throw new RuntimeException('SkydropX: faltan credenciales (Client ID y Client Secret).');
        }

        $cacheKey = 'skydropx.token.'.md5($this->baseUrl().'|'.$clientId);

        if (! $refresh && ($cached = Cache::get($cacheKey))) {
            return (string) $cached;
        }

        // La API de Skydropx exige form-urlencoded en /api/v1/oauth/token.
        $response = Http::timeout($this->timeout())
            ->acceptJson()
            ->asForm()
            ->post($this->baseUrl().'/oauth/token', [
                'grant_type' => 'client_credentials',
                'client_id' => $clientId,
                'client_secret' => $clientSecret,
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('SkydropX: no se pudo obtener el token (HTTP '.$response->status().'): '.$this->errorMessage($response->json(), $response->body()));
        }

        $token = (string) $response->json('access_token');

        if ($token === '') {
            throw new RuntimeException('SkydropX: la respuesta del token no trae access_token.');
        }

        $expires = max(60, (int) $response->json('expires_in', 7200) - 60);
        Cache::put($cacheKey, $token, $expires);

        return $token;
    }

    /**
     * Cotiza en SkydropX. Crea la cotización (POST /quotations), espera a que
     * termine (GET /quotations/{id}) y devuelve las tarifas disponibles.
     *
     * @return array<int, array<string, mixed>>
     */
    public function quote(array $payload): array
    {
        $quotation = $this->buildQuotationPayload($payload);

        $response = $this->client()->post($this->baseUrl().'/quotations', $quotation);

        if (! $response->successful()) {
            throw new RuntimeException('SkydropX: la cotización falló (HTTP '.$response->status().'): '.$this->errorMessage($response->json(), $response->body()));
        }

        $quotationId = (string) ($response->json('id') ?? $response->json('data.id') ?? '');

        if ($quotationId === '') {
            throw new RuntimeException('SkydropX: la cotización no devolvió id.');
        }

        $data = $this->waitForQuotation($quotationId);

        $rates = $data['rates'] ?? [];

        if (! is_array($rates)) {
            return [];
        }

        $result = [];

        foreach ($rates as $rate) {
            if (! is_array($rate) || ($rate['success'] ?? true) === false) {
                continue;
            }

            $rateId = (string) ($rate['id'] ?? '');
            $total = $this->numericAmount($rate['total'] ?? null);
            if ($total <= 0) {
                $total = $this->numericAmount($rate['amount'] ?? null);
            }

            if ($rateId === '' || $total <= 0) {
                continue;
            }

            $providerKey = $this->providerKey((string) ($rate['provider_name'] ?? $rate['provider_display_name'] ?? ''));
            $provider = trim((string) ($rate['provider_display_name'] ?? ''));
            if ($provider === '') {
                $provider = $this->providerDisplayName($providerKey, (string) ($rate['provider_name'] ?? ''));
            }

            $serviceName = trim((string) ($rate['provider_service_name'] ?? ''));
            if ($serviceName === '') {
                $serviceName = $this->humanizeServiceCode((string) ($rate['provider_service_code'] ?? ''));
            }
            if ($serviceName === '') {
                $serviceName = 'Servicio';
            }

            $carrierName = trim((string) ($rate['provider_name'] ?? '')) ?: $provider;

            $result[] = [
                'quotation_id' => $quotationId,
                'rate_id' => $rateId,
                'carrier_name' => $carrierName,
                'provider_key' => $providerKey,
                'provider' => $provider,
                'service' => $serviceName,
                'service_code' => isset($rate['provider_service_code']) ? (string) $rate['provider_service_code'] : null,
                'total' => $total,
                'currency' => strtoupper((string) ($rate['currency_code'] ?? 'MXN')),
                'days' => isset($rate['days']) ? (int) $rate['days'] : null,
                'raw' => $rate,
            ];
        }

        return $result;
    }

    /**
     * Convierte importes de la API (string u objeto) a número.
     */
    protected function numericAmount(mixed $value): float
    {
        if (is_numeric($value)) {
            return (float) $value;
        }

        if (is_string($value)) {
            $clean = str_replace([',', '$', ' '], '', $value);

            return is_numeric($clean) ? (float) $clean : 0.0;
        }

        return 0.0;
    }

    /**
     * Clave normalizada de la paquetería del rate (fedex, dhl, ups, estafeta,
     * paquete_express, ...) para elegir logo y nombre.
     */
    protected function providerKey(string $name): string
    {
        $key = strtolower((string) preg_replace('/[^a-z0-9]+/i', '', $name));

        return match (true) {
            $key === '' => 'skydropx',
            str_contains($key, 'paquete') || str_contains($key, 'paquetexpress') => 'paquete_express',
            str_contains($key, 'fedex') => 'fedex',
            str_contains($key, 'dhl') => 'dhl',
            str_contains($key, 'ups') => 'ups',
            str_contains($key, 'estafeta') => 'estafeta',
            str_contains($key, 'redpack') => 'redpack',
            str_contains($key, '99') => '99minutos',
            default => $key,
        };
    }

    protected function providerDisplayName(string $providerKey, string $fallback): string
    {
        $names = [
            'fedex' => 'FedEx',
            'dhl' => 'DHL',
            'ups' => 'UPS',
            'estafeta' => 'Estafeta',
            'paquete_express' => 'Paquete Express',
            'redpack' => 'Redpack',
            '99minutos' => '99 Minutos',
            'jyt' => 'J&T Express',
            'carssa' => 'Carssa',
            'skydropx' => 'SkydropX',
        ];

        if (isset($names[$providerKey])) {
            return $names[$providerKey];
        }

        $fallback = trim($fallback);

        return $fallback !== '' ? ucwords(str_replace(['_', '-'], ' ', $fallback)) : 'SkydropX';
    }

    protected function humanizeServiceCode(string $code): string
    {
        $code = trim(str_replace(['_', '-'], ' ', $code));

        return $code !== '' ? ucwords(strtolower($code)) : '';
    }

    /**
     * Consulta la cotización hasta que is_completed sea true.
     */
    protected function waitForQuotation(string $quotationId): array
    {
        $attempts = max(1, (int) config('services.skydropx.poll_attempts', 30));
        $delayMs = max(0, (int) config('services.skydropx.poll_delay_ms', 1000));
        $data = [];

        for ($attempt = 1; $attempt <= $attempts; $attempt++) {
            $response = $this->client()->get($this->baseUrl().'/quotations/'.rawurlencode($quotationId));

            if (! $response->successful()) {
                throw new RuntimeException('SkydropX: no se pudo consultar la cotización (HTTP '.$response->status().'): '.$this->errorMessage($response->json(), $response->body()));
            }

            $data = (array) $response->json();
            if (isset($data['data']) && is_array($data['data']) && ! isset($data['rates']) && ! isset($data['is_completed'])) {
                $data = $data['data'];
            }

            $completed = (($data['is_completed'] ?? false) === true)
                || (($data['status'] ?? null) === 'is_completed');

            if ($completed) {
                return $data;
            }

            if ($attempt < $attempts && $delayMs > 0) {
                usleep($delayMs * 1000);
            }
        }

        throw new RuntimeException('SkydropX: la cotización '.$quotationId.' no terminó a tiempo.');
    }

    /**
     * Crea un envío en SkydropX con un rate_id de una cotización previa.
     * En sandbox activa auto_advance para simular el avance del rastreo.
     */
    public function createShipment(array $payload): array
    {
        $rateId = (string) ($payload['rate_id'] ?? $payload['skydropx_rate_id'] ?? $payload['metadata']['skydropx_rate_id'] ?? '');

        if ($rateId === '') {
            throw new RuntimeException('SkydropX: falta el rate_id de la cotización.');
        }

        $shipment = [
            'rate_id' => $rateId,
            'printing_format' => ($payload['printing_format'] ?? 'standard') === 'thermal' ? 'thermal' : 'standard',
            'address_from' => $payload['address_from'] ?? $this->addressFromShipmentPayload($payload, 'sender'),
            'address_to' => $payload['address_to'] ?? $this->addressFromShipmentPayload($payload, 'receiver'),
            'consignment_note' => (string) ($payload['consignment_note'] ?? $payload['carta_porte_clave'] ?? config('services.skydropx.consignment_note', '53102400')),
            'package_type' => (string) ($payload['package_type_code'] ?? config('services.skydropx.package_type', '4G')),
        ];

        if (array_key_exists('declared_value', $payload) && is_numeric($payload['declared_value'])) {
            $shipment['declared_value'] = (float) $payload['declared_value'];
        }

        if (! empty($payload['insured'])) {
            $shipment['protected'] = true;
        }

        if ($this->isSandbox() && ($payload['auto_advance'] ?? true)) {
            $shipment['auto_advance'] = true;
        }

        $response = $this->client()->post($this->baseUrl().'/shipments', ['shipment' => $shipment]);

        if (! $response->successful()) {
            throw new RuntimeException('SkydropX: no se pudo crear el envío (HTTP '.$response->status().'): '.$this->errorMessage($response->json(), $response->body()));
        }

        $postAttributes = $response->json('data.attributes')
            ?? $response->json('attributes')
            ?? $response->json('shipment')
            ?? $response->json();

        if (! is_array($postAttributes)) {
            $postAttributes = [];
        }

        $shipmentId = (string) ($response->json('data.id') ?? $postAttributes['id'] ?? '');

        // El POST /shipments no siempre devuelve el tracking number real ni la
        // label_url. Solo se consulta GET /shipments/{id} si falta alguno, con
        // pocos intentos para no bloquear la creación del envío.
        $attributes = $postAttributes;
        $hasTracking = ! empty($postAttributes['tracking_number']) || ! empty($postAttributes['master_tracking_number']);
        $hasLabel = ! empty($postAttributes['label_url']);
        if ($shipmentId !== '' && (! $hasTracking || ! $hasLabel)) {
            try {
                $fetched = $this->waitForShipment($shipmentId);
                $fetchedAttributes = $fetched['attributes'] ?? [];
                if (is_array($fetchedAttributes) && ! empty($fetchedAttributes)) {
                    $attributes = array_merge($postAttributes, $fetchedAttributes);
                }
            } catch (\Throwable $e) {
                // Conserva los datos del POST si la consulta falla.
            }
        }

        return [
            'id' => $shipmentId !== '' ? $shipmentId : (string) ($attributes['id'] ?? ''),
            'tracking_number' => (string) ($attributes['tracking_number'] ?? $attributes['master_tracking_number'] ?? ''),
            'master_tracking_number' => isset($attributes['master_tracking_number']) ? (string) $attributes['master_tracking_number'] : null,
            'label_url' => isset($attributes['label_url']) ? (string) $attributes['label_url'] : null,
            'tracking_url_provider' => isset($attributes['tracking_url_provider']) ? (string) $attributes['tracking_url_provider'] : null,
            'tracking_status' => isset($attributes['tracking_status']) ? (string) $attributes['tracking_status'] : null,
            'provider_name' => isset($attributes['provider_name']) ? (string) $attributes['provider_name'] : null,
            'raw' => $attributes,
        ];
    }

    /**
     * Consulta GET /shipments/{id} hasta que la label_url esté disponible.
     *
     * @return array{attributes: array<string, mixed>}
     */
    protected function waitForShipment(string $shipmentId): array
    {
        $attempts = max(1, (int) config('services.skydropx.shipment_poll_attempts', 6));
        $delayMs = max(0, (int) config('services.skydropx.shipment_poll_delay_ms', 400));
        $attributes = [];

        for ($attempt = 1; $attempt <= $attempts; $attempt++) {
            $response = $this->client()->get($this->baseUrl().'/shipments/'.rawurlencode($shipmentId));

            if (! $response->successful()) {
                throw new RuntimeException('SkydropX: no se pudo consultar el envío (HTTP '.$response->status().'): '.$this->errorMessage($response->json(), $response->body()));
            }

            $data = (array) $response->json();
            $attributes = $data['data']['attributes'] ?? $data['attributes'] ?? $data['shipment'] ?? $data;
            if (! is_array($attributes)) {
                $attributes = [];
            }

            // Espera a que SkydropX genere la etiqueta; el tracking puede
            // llegar antes que la label_url.
            if (! empty($attributes['label_url'])) {
                return ['attributes' => $attributes];
            }

            if ($attempt < $attempts && $delayMs > 0) {
                usleep($delayMs * 1000);
            }
        }

        return ['attributes' => $attributes];
    }

    /**
     * Obtiene la etiqueta de un envío ya creado en SkydropX.
     */
    public function fetchLabelUrl(string $shipmentId): ?string
    {
        $response = $this->client()->get($this->baseUrl().'/shipments/'.rawurlencode($shipmentId));

        if (! $response->successful()) {
            throw new RuntimeException('SkydropX: no se pudo consultar el envío (HTTP '.$response->status().'): '.$this->errorMessage($response->json(), $response->body()));
        }

        $data = (array) $response->json();
        $attributes = $data['data']['attributes'] ?? $data['attributes'] ?? $data['shipment'] ?? $data;
        if (! is_array($attributes)) {
            return null;
        }

        $url = trim((string) ($attributes['label_url'] ?? ''));

        return $url !== '' ? $url : null;
    }

    /**
     * Consulta el rastreo de una guía.
     *
     * @return array<int, array<string, mixed>>
     */
    public function track(string $trackingNumber, ?string $carrierName = null): array
    {
        $carrierName = $carrierName
            ?: (string) config('services.skydropx.tracking_carrier', 'skydropx');

        $response = $this->client()->get($this->baseUrl().'/shipments/tracking', [
            'tracking_number' => $trackingNumber,
            'carrier_name' => $carrierName,
        ]);

        if (! $response->successful()) {
            throw new RuntimeException('SkydropX: no se pudo consultar el rastreo (HTTP '.$response->status().'): '.$this->errorMessage($response->json(), $response->body()));
        }

        $events = [];

        foreach ((array) $response->json('data', []) as $item) {
            $attributes = is_array($item) ? ($item['attributes'] ?? $item) : [];
            $events[] = [
                'status' => $attributes['status'] ?? null,
                'description' => $attributes['event_description'] ?? $attributes['description'] ?? null,
                'location' => $attributes['location'] ?? null,
                'date' => $attributes['date'] ?? null,
            ];
        }

        return $events;
    }

    /**
     * Prueba de conexión: valida credenciales y devuelve datos del ambiente.
     */
    public function testConnection(): array
    {
        $token = $this->token(true);

        return [
            'ok' => true,
            'mode' => $this->isSandbox() ? 'sandbox' : 'production',
            'base_url' => $this->baseUrl(),
            'token' => substr($token, 0, 8).'…',
        ];
    }

    /**
     * Arma el cuerpo de POST /api/v1/quotations.
     */
    public function buildQuotationPayload(array $payload): array
    {
        $countryFrom = strtoupper((string) ($payload['origin_country'] ?? 'MX'));
        $countryTo = strtoupper((string) ($payload['destination_country'] ?? 'MX'));

        $parcel = [
            'length' => max(1, (int) round((float) ($payload['length'] ?? 10))),
            'width' => max(1, (int) round((float) ($payload['width'] ?? 10))),
            'height' => max(1, (int) round((float) ($payload['height'] ?? 10))),
            'weight' => max(0.1, (float) ($payload['weight'] ?? 1)),
        ];

        if (isset($payload['declared_value']) && (float) $payload['declared_value'] > 0) {
            $parcel['declared_value'] = (float) $payload['declared_value'];
        }

        return [
            'quotation' => [
                'address_from' => $this->quotationAddress(
                    $countryFrom,
                    (string) ($payload['origin_zip'] ?? ''),
                    $payload['origin_state'] ?? null,
                    $payload['origin_city'] ?? null,
                    $payload['origin_colony'] ?? null,
                    $payload['origin_rfc'] ?? null
                ),
                'address_to' => $this->quotationAddress(
                    $countryTo,
                    (string) ($payload['destination_zip'] ?? ''),
                    $payload['destination_state'] ?? null,
                    $payload['destination_city'] ?? null,
                    $payload['destination_colony'] ?? null,
                    $payload['destination_rfc'] ?? null
                ),
                'parcels' => [$parcel],
            ],
        ];
    }

    protected function quotationAddress(
        string $country,
        string $postalCode,
        ?string $state,
        ?string $city,
        ?string $colony,
        ?string $taxId = null
    ): array {
        $lookup = null;

        if ($postalCode !== '' && (blank($state) || blank($city) || blank($colony))) {
            try {
                $lookup = $this->postal->lookup($postalCode, $country);
            } catch (\Throwable $e) {
                $lookup = null;
            }
        }

        $state = trim((string) ($state ?: ($lookup['state'] ?? ''))) ?: 'No especificado';
        $city = trim((string) ($city ?: ($lookup['city'] ?? $lookup['municipality'] ?? ''))) ?: $state;
        $colony = trim((string) ($colony ?: ($lookup['colonies'][0] ?? $city))) ?: $city;

        $address = [
            'country_code' => $country,
            'postal_code' => $postalCode,
            'area_level1' => $state,
            'area_level2' => $city,
            'area_level3' => $colony,
        ];

        if (! empty($taxId)) {
            $address['tax_id_number'] = $taxId;
        }

        return $address;
    }

    /**
     * Arma address_from / address_to para POST /api/v1/shipments.
     */
    protected function addressFromShipmentPayload(array $payload, string $prefix): array
    {
        $value = fn (string $key, $default = null) => $payload[$prefix.'_'.$key] ?? $default;

        // La API exige email en address_from y address_to. Si falta, se usa
        // el correo de la otra parte o un correo de respaldo válido.
        $email = trim((string) $value('email', ''));
        if ($email === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $otherPrefix = $prefix === 'receiver' ? 'sender' : 'receiver';
            $otherEmail = trim((string) ($payload[$otherPrefix.'_email'] ?? ''));
            $email = filter_var($otherEmail, FILTER_VALIDATE_EMAIL)
                ? $otherEmail
                : (string) config('services.skydropx.fallback_email', 'envios@senvios.com');
        }

        $address = [
            'country_code' => strtoupper((string) $value('country', 'MX')),
            'postal_code' => (string) $value('postal_code', ''),
            'area_level1' => (string) $value('state', ''),
            'area_level2' => (string) $value('city', ''),
            'area_level3' => (string) $value('colony', $value('city', '')),
            'street1' => (string) $value('address', ''),
            'name' => (string) $value('name', ''),
            'phone' => (string) $value('phone', ''),
            'email' => $email,
        ];

        foreach ([
            'company' => 'company',
            'reference' => 'references',
            'additional_info' => 'additional_info',
            'tax_id_number' => 'rfc',
        ] as $target => $source) {
            $v = $value($source);
            if (! blank($v)) {
                $address[$target] = (string) $v;
            }
        }

        // La API de Skydropx exige `reference` no vacío en address_from/address_to.
        // Si el usuario no capturó referencias, se usa la calle/colonia/ciudad.
        if (blank($address['reference'] ?? null)) {
            $fallback = trim((string) ($value('address') ?: $value('colony') ?: $value('city') ?: 'N/A'));
            $address['reference'] = $fallback !== '' ? $fallback : 'N/A';
        }

        return $address;
    }

    protected function client()
    {
        return Http::withToken($this->token())
            ->acceptJson()
            ->asJson()
            ->connectTimeout(min(5, $this->timeout()))
            ->timeout($this->timeout());
    }

    protected function timeout(): int
    {
        return max(5, (int) config('services.skydropx.timeout', 20));
    }

    protected function errorMessage(mixed $json, string $fallback): string
    {
        if (is_array($json)) {
            $message = $json['error_description'] ?? $json['message'] ?? $json['error'] ?? null;
            if (is_array($message)) {
                $message = json_encode($message, JSON_UNESCAPED_UNICODE);
            }
            if (! empty($message)) {
                return mb_substr((string) $message, 0, 300);
            }
        }

        return mb_substr(trim($fallback), 0, 300);
    }
}
