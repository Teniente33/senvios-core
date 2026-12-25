<?php

namespace App\Services\Carriers\DTOs;

/**
 * Solicitud de cotización normalizada.
 */
class QuoteRequestDTO
{
    public function __construct(
        public string $originCountry = 'MX',
        public string $originZip = '',
        public string $destinationCountry = 'MX',
        public string $destinationZip = '',
        public string $shipmentType = 'nacional',
        public float $weight = 1.0,
        public float $length = 0.0,
        public float $width = 0.0,
        public float $height = 0.0,
        public float $declaredValue = 0.0,
        public string $deliveryType = 'domicilio',
        public ?string $packageType = null,
        public ?string $originState = null,
        public ?string $originCity = null,
        public ?string $originColony = null,
        public ?string $destinationState = null,
        public ?string $destinationCity = null,
        public ?string $destinationColony = null,
        public ?string $originRfc = null,
        public ?string $destinationRfc = null,
        public array $raw = [],
    ) {}

    public static function fromArray(array $payload): self
    {
        $country = fn (string $key, string $default) => strtoupper((string) ($payload[$key] ?? $default));

        $origin = $country('origin_country', 'MX');
        $destination = $country('destination_country', 'MX');
        $weight = (float) ($payload['total_weight'] ?? $payload['weight'] ?? 1);

        return new self(
            originCountry: $origin,
            originZip: trim((string) ($payload['origin_zip'] ?? '')),
            destinationCountry: $destination,
            destinationZip: trim((string) ($payload['destination_zip'] ?? '')),
            shipmentType: (string) ($payload['shipment_type'] ?? ($origin === $destination ? 'nacional' : 'internacional')),
            weight: max(0.1, $weight),
            length: (float) ($payload['length'] ?? 0),
            width: (float) ($payload['width'] ?? 0),
            height: (float) ($payload['height'] ?? 0),
            declaredValue: (float) ($payload['total_declared_value'] ?? $payload['declared_value'] ?? 0),
            deliveryType: (string) ($payload['delivery_type'] ?? 'domicilio'),
            packageType: isset($payload['package_type']) ? (string) $payload['package_type'] : null,
            originState: isset($payload['origin_state']) ? (string) $payload['origin_state'] : null,
            originCity: isset($payload['origin_city']) ? (string) $payload['origin_city'] : null,
            originColony: isset($payload['origin_colony']) ? (string) $payload['origin_colony'] : null,
            destinationState: isset($payload['destination_state']) ? (string) $payload['destination_state'] : null,
            destinationCity: isset($payload['destination_city']) ? (string) $payload['destination_city'] : null,
            destinationColony: isset($payload['destination_colony']) ? (string) $payload['destination_colony'] : null,
            originRfc: isset($payload['origin_rfc']) ? (string) $payload['origin_rfc'] : null,
            destinationRfc: isset($payload['destination_rfc']) ? (string) $payload['destination_rfc'] : null,
            raw: $payload,
        );
    }

    /**
     * Forma plana que consumen los drivers existentes (TariffDriver, Skydropx).
     */
    public function toArray(): array
    {
        return array_merge($this->raw, [
            'origin_country' => $this->originCountry,
            'origin_zip' => $this->originZip,
            'destination_country' => $this->destinationCountry,
            'destination_zip' => $this->destinationZip,
            'shipment_type' => $this->shipmentType,
            'weight' => $this->weight,
            'length' => $this->length,
            'width' => $this->width,
            'height' => $this->height,
            'declared_value' => $this->declaredValue,
            'delivery_type' => $this->deliveryType,
            'package_type' => $this->packageType,
        ]);
    }

    public function cacheKey(): string
    {
        $data = $this->toArray();
        ksort($data);

        return md5(json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }
}
