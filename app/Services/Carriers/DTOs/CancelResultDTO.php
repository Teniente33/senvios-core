<?php

namespace App\Services\Carriers\DTOs;

class CancelResultDTO
{
    public function __construct(
        public bool $cancelled,
        public string $status = 'cancelled',
        public string $message = '',
        public array $raw = [],
    ) {}

    public function toArray(): array
    {
        return [
            'cancelled' => $this->cancelled,
            'status' => $this->status,
            'message' => $this->message,
            'raw' => $this->raw,
        ];
    }

    public static function fromArray(array $data): self
    {
        return new self(
            cancelled: (bool) ($data['cancelled'] ?? false),
            status: (string) ($data['status'] ?? 'cancelled'),
            message: (string) ($data['message'] ?? ''),
            raw: (array) ($data['raw'] ?? []),
        );
    }
}
