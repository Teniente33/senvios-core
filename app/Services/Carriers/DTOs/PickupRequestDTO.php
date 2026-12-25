<?php

namespace App\Services\Carriers\DTOs;

class PickupRequestDTO
{
    public function __construct(
        public array $payload = [],
        public ?string $idempotencyKey = null,
    ) {}

    public static function fromArray(array $payload, ?string $idempotencyKey = null): self
    {
        return new self($payload, $idempotencyKey);
    }

    public function toArray(): array
    {
        return $this->payload;
    }
}
