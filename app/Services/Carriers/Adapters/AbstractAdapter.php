<?php

namespace App\Services\Carriers\Adapters;

use App\Models\CarrierAccount;
use App\Services\Carriers\Contracts\CarrierAdapterInterface;
use App\Services\Carriers\DTOs\CancelResultDTO;
use App\Services\Carriers\DTOs\ConnectionResultDTO;
use App\Services\Carriers\DTOs\CoverageRequestDTO;
use App\Services\Carriers\DTOs\CoverageResultDTO;
use App\Services\Carriers\DTOs\LabelRequestDTO;
use App\Services\Carriers\DTOs\LabelResultDTO;
use App\Services\Carriers\DTOs\PickupRequestDTO;
use App\Services\Carriers\DTOs\PickupResultDTO;
use App\Services\Carriers\DTOs\ProofOfDeliveryDTO;
use App\Services\Carriers\DTOs\QuoteRequestDTO;
use App\Services\Carriers\DTOs\TrackingEventDTO;
use App\Services\Carriers\Engine\Exceptions\CapabilityNotSupportedException;
use App\Services\Carriers\QuoteResponseNormalizer;
use Illuminate\Http\Request;

/**
 * Base de todos los adaptadores. Las capacidades no soportadas lanzan
 * CapabilityNotSupportedException; nunca se inventan llamadas a APIs.
 */
abstract class AbstractAdapter implements CarrierAdapterInterface
{
    public function __construct(protected CarrierAccount $account) {}

    public function account(): CarrierAccount
    {
        return $this->account;
    }

    public function providerKey(): string
    {
        return (string) $this->account->carrier;
    }

    /**
     * Capacidades por defecto del adaptador. El admin puede restringirlas
     * desde la cuenta; nunca puede agregar capacidades no implementadas.
     *
     * @param array<int, string> $defaults
     * @return array<int, string>
     */
    protected function resolveCapabilities(array $defaults): array
    {
        $override = $this->account->capabilities;

        if (! is_array($override) || count($override) === 0) {
            return array_values($defaults);
        }

        $valid = array_values(array_intersect($defaults, $override));

        return count($valid) > 0 ? $valid : array_values($defaults);
    }

    public function supports(string $capability): bool
    {
        if ($capability === self::CAP_WEBHOOK) {
            return (bool) config('carriers.webhooks.enabled', false);
        }

        return in_array($capability, $this->capabilities(), true);
    }

    protected function unsupported(string $capability): never
    {
        throw new CapabilityNotSupportedException($this->providerKey(), $capability);
    }

    public function quote(QuoteRequestDTO $request): array
    {
        $this->unsupported(self::CAP_QUOTE);
    }

    public function coverage(CoverageRequestDTO $request): CoverageResultDTO
    {
        $this->unsupported(self::CAP_COVERAGE);
    }

    public function createLabel(LabelRequestDTO $request): LabelResultDTO
    {
        $this->unsupported(self::CAP_LABEL);
    }

    public function cancelLabel(string $externalId, array $context = []): CancelResultDTO
    {
        $this->unsupported(self::CAP_CANCEL);
    }

    public function track(string $trackingNumber, array $context = []): array
    {
        $this->unsupported(self::CAP_TRACKING);
    }

    public function createPickup(PickupRequestDTO $request): PickupResultDTO
    {
        $this->unsupported(self::CAP_PICKUP);
    }

    public function proofOfDelivery(string $trackingNumber, array $context = []): ProofOfDeliveryDTO
    {
        $this->unsupported(self::CAP_POD);
    }

    public function testConnection(): ConnectionResultDTO
    {
        return new ConnectionResultDTO(
            ok: true,
            provider: $this->providerKey(),
            environment: $this->account->environmentMode(),
            message: 'Adaptador disponible.',
            details: ['category' => config('carriers.providers.'.$this->providerKey().'.category', 'direct')],
        );
    }

    /**
     * Verificación genérica de firma HMAC-SHA256 con CARRIER_WEBHOOK_SECRET.
     * Los proveedores con firma propia pueden sobrescribir este método.
     */
    public function verifyWebhook(Request $request): bool
    {
        if (! config('carriers.webhooks.enabled', false)) {
            return false;
        }

        $secret = trim((string) config('carriers.webhooks.secret'));

        if ($secret === '') {
            return false;
        }

        $signature = (string) ($request->header('X-Carrier-Signature') ?? '');

        if ($signature === '') {
            return false;
        }

        if (str_starts_with($signature, 'sha256=')) {
            $signature = substr($signature, 7);
        }

        $expected = hash_hmac('sha256', $request->getContent(), $secret);

        return hash_equals($expected, $signature);
    }

    /**
     * Parseo genérico de un webhook a un evento normalizado. No asume
     * endoints: solo lee el JSON recibido del proveedor.
     *
     * @return array<string, mixed>
     */
    public function parseWebhook(Request $request): array
    {
        $payload = $request->json()->all();
        if (! is_array($payload) || count($payload) === 0) {
            $payload = json_decode($request->getContent(), true) ?: [];
        }

        $data = isset($payload['data']) && is_array($payload['data']) ? $payload['data'] : $payload;

        $status = $data['status'] ?? $data['event_status'] ?? $data['tracking_status'] ?? null;

        return [
            'provider' => $this->providerKey(),
            'external_id' => isset($data['external_id']) ? (string) $data['external_id'] : (isset($data['id']) ? (string) $data['id'] : null),
            'event_type' => isset($data['type']) ? (string) $data['type'] : (isset($data['event']) ? (string) $data['event'] : null),
            'tracking_number' => isset($data['tracking_number']) ? (string) $data['tracking_number'] : (isset($data['master_tracking_number']) ? (string) $data['master_tracking_number'] : null),
            'original_status' => is_string($status) ? $status : null,
            'status' => QuoteResponseNormalizer::normalizeStatus(is_string($status) ? $status : null),
            'description' => isset($data['description']) ? (string) $data['description'] : (isset($data['message']) ? (string) $data['message'] : null),
            'location' => isset($data['location']) ? (string) $data['location'] : null,
            'occurred_at' => isset($data['date']) ? (string) $data['date'] : (isset($data['occurred_at']) ? (string) $data['occurred_at'] : null),
            'raw' => $payload,
        ];
    }
}
