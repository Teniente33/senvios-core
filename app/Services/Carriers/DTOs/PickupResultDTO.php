<?php

namespace App\Services\Carriers\DTOs;

class PickupResultDTO
{
    public function __construct(
        public string $provider,
        public string $pickupId = '',
        public string $status = 'scheduled',
        public ?string $scheduledAt = null,
        public ?string $confirmation = null,
        public array $raw = [],
    ) {}

    public function toArray(): array
    {
        return [
            'provider' => $this->provider,
            'pickup_id' => $this->pickupId,
            'status' => $this->status,
            'scheduled_at' => $this->scheduledAt,
            'confirmation' => $this->confirmation,
            'raw' => $this->raw,
        ];
    }

    public static function fromArray(array $data): self
    {
        return new self(
            provider: (string) ($data['provider'] ?? ''),
            pickupId: (string) ($data['pickup_id'] ?? ''),
            status: (string) ($data['status'] ?? 'scheduled'),
            scheduledAt: isset($data['scheduled_at']) ? (string) $data['scheduled_at'] : null,
            confirmation: isset($data['confirmation']) ? (string) $data['confirmation'] : null,
            raw: (array) ($data['raw'] ?? []),
        );
    }
}
