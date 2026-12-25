<?php

namespace App\Services\Carriers\DTOs;

class CoverageResultDTO
{
    public function __construct(
        public bool $covered,
        public string $message = '',
        public ?string $serviceLevel = null,
        public array $details = [],
    ) {}

    public function toArray(): array
    {
        return [
            'covered' => $this->covered,
            'message' => $this->message,
            'service_level' => $this->serviceLevel,
            'details' => $this->details,
        ];
    }
}
