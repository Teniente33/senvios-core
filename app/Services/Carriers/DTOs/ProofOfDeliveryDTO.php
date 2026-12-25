<?php

namespace App\Services\Carriers\DTOs;

class ProofOfDeliveryDTO
{
    public function __construct(
        public bool $available,
        public ?string $url = null,
        public ?string $recipientName = null,
        public ?string $deliveredAt = null,
        public ?string $message = null,
        public array $raw = [],
    ) {}

    public function toArray(): array
    {
        return [
            'available' => $this->available,
            'url' => $this->url,
            'recipient_name' => $this->recipientName,
            'delivered_at' => $this->deliveredAt,
            'message' => $this->message,
            'raw' => $this->raw,
        ];
    }
}
