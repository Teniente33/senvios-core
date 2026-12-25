<?php

namespace App\Services\Carriers\DTOs;

class CoverageRequestDTO
{
    public function __construct(
        public string $originCountry = 'MX',
        public string $originZip = '',
        public string $destinationCountry = 'MX',
        public string $destinationZip = '',
        public ?string $postalCode = null,
        public ?string $country = null,
        public array $raw = [],
    ) {}

    public static function fromArray(array $payload): self
    {
        $origin = strtoupper((string) ($payload['origin_country'] ?? $payload['country'] ?? 'MX'));
        $destination = strtoupper((string) ($payload['destination_country'] ?? $payload['country'] ?? 'MX'));

        return new self(
            originCountry: $origin,
            originZip: trim((string) ($payload['origin_zip'] ?? $payload['postal_code'] ?? '')),
            destinationCountry: $destination,
            destinationZip: trim((string) ($payload['destination_zip'] ?? $payload['postal_code'] ?? '')),
            postalCode: isset($payload['postal_code']) ? (string) $payload['postal_code'] : null,
            country: isset($payload['country']) ? (string) $payload['country'] : null,
            raw: $payload,
        );
    }
}
