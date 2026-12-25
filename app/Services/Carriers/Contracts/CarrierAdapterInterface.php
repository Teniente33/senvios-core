<?php

namespace App\Services\Carriers\Contracts;

use App\Models\CarrierAccount;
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
use App\Services\Carriers\DTOs\QuoteResultDTO;
use App\Services\Carriers\DTOs\TrackingEventDTO;
use Illuminate\Http\Request;

/**
 * Interfaz común del Motor Universal de Integración de Paqueterías.
 *
 * Cada proveedor (agregador, paquetería directa, transporte terrestre o
 * logística propia) implementa esta interfaz. El motor solo conoce esta
 * interfaz; agregar un proveedor nuevo no requiere tocar el núcleo.
 */
interface CarrierAdapterInterface
{
    public const CAP_QUOTE = 'quote';
    public const CAP_COVERAGE = 'coverage';
    public const CAP_LABEL = 'label';
    public const CAP_CANCEL = 'cancel';
    public const CAP_TRACKING = 'tracking';
    public const CAP_PICKUP = 'pickup';
    public const CAP_POD = 'pod';
    public const CAP_WEBHOOK = 'webhook';
    public const CAP_TEST = 'test';

    public function account(): CarrierAccount;

    public function providerKey(): string;

    /**
     * @return array<int, string>
     */
    public function capabilities(): array;

    public function supports(string $capability): bool;

    /**
     * @return array<int, QuoteResultDTO>
     */
    public function quote(QuoteRequestDTO $request): array;

    public function coverage(CoverageRequestDTO $request): CoverageResultDTO;

    public function createLabel(LabelRequestDTO $request): LabelResultDTO;

    public function cancelLabel(string $externalId, array $context = []): CancelResultDTO;

    /**
     * @return array<int, TrackingEventDTO>
     */
    public function track(string $trackingNumber, array $context = []): array;

    public function createPickup(PickupRequestDTO $request): PickupResultDTO;

    public function proofOfDelivery(string $trackingNumber, array $context = []): ProofOfDeliveryDTO;

    public function testConnection(): ConnectionResultDTO;

    public function verifyWebhook(Request $request): bool;

    /**
     * @return array<string, mixed>
     */
    public function parseWebhook(Request $request): array;
}
