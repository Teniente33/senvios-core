<?php

namespace App\Services\Carriers\DTOs;

class LabelResultDTO
{
    public function __construct(
        public string $provider,
        public string $externalId = '',
        public string $trackingNumber = '',
        public ?string $masterTrackingNumber = null,
        public ?string $labelUrl = null,
        public ?string $trackingUrl = null,
        public string $status = 'created',
        public bool $local = false,
        public array $raw = [],
    ) {}

    public function toArray(): array
    {
        return [
            'provider' => $this->provider,
            'external_id' => $this->externalId,
            'id' => $this->externalId,
            'tracking_number' => $this->trackingNumber,
            'master_tracking_number' => $this->masterTrackingNumber,
            'label_url' => $this->labelUrl,
            'tracking_url' => $this->trackingUrl,
            'status' => $this->status,
            'local' => $this->local,
            'raw' => $this->raw,
        ];
    }

    public static function fromArray(array $data): self
    {
        return new self(
            provider: (string) ($data['provider'] ?? ''),
            externalId: (string) ($data['external_id'] ?? $data['id'] ?? ''),
            trackingNumber: (string) ($data['tracking_number'] ?? ''),
            masterTrackingNumber: isset($data['master_tracking_number']) ? (string) $data['master_tracking_number'] : null,
            labelUrl: isset($data['label_url']) ? (string) $data['label_url'] : null,
            trackingUrl: isset($data['tracking_url']) ? (string) $data['tracking_url'] : null,
            status: (string) ($data['status'] ?? 'created'),
            local: (bool) ($data['local'] ?? false),
            raw: (array) ($data['raw'] ?? []),
        );
    }
}
