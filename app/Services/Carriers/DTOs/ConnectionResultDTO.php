<?php

namespace App\Services\Carriers\DTOs;

class ConnectionResultDTO
{
    public function __construct(
        public bool $ok,
        public string $provider,
        public string $environment = 'sandbox',
        public string $message = '',
        public array $details = [],
    ) {}

    public function toArray(): array
    {
        return [
            'ok' => $this->ok,
            'provider' => $this->provider,
            'environment' => $this->environment,
            'message' => $this->message,
            'details' => $this->details,
        ];
    }
}
