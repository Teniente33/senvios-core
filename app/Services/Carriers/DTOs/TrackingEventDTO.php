<?php

namespace App\Services\Carriers\DTOs;

class TrackingEventDTO
{
    public function __construct(
        public string $status,
        public ?string $originalStatus = null,
        public ?string $description = null,
        public ?string $location = null,
        public ?string $occurredAt = null,
        public ?string $externalId = null,
        public array $raw = [],
    ) {}

    public function toArray(): array
    {
        return [
            'status' => $this->status,
            'original_status' => $this->originalStatus,
            'description' => $this->description,
            'location' => $this->location,
            'occurred_at' => $this->occurredAt,
            'external_id' => $this->externalId,
            'raw' => $this->raw,
        ];
    }
}
