<?php

namespace App\Modules\Tracking\DTOs;

class TrackingEventDTO
{
    public function __construct(
        public string $tracking,
        public string $status,
        public string $city,
        public string $country,
        public string $timestamp
    ) {}
}
