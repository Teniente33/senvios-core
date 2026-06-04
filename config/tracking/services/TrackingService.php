<?php

namespace App\Modules\Tracking\Services;

use Illuminate\Support\Facades\Redis;

class TrackingService
{
    public function latestStatus(
        string $tracking
    ): ?array {

        $key = "tracking:{$tracking}";

        $data = Redis::get($key);

        return $data
            ? json_decode($data,true)
            : null;
    }

    public function storeStatus(
        string $tracking,
        array $payload
    ): void {

        Redis::set(
            "tracking:{$tracking}",
            json_encode($payload)
        );
    }

    public function pushEvent(
        string $tracking,
        array $event
    ): void {

        Redis::lpush(
            "tracking:events:{$tracking}",
            json_encode($event)
        );

        Redis::ltrim(
            "tracking:events:{$tracking}",
            0,
            49
        );
    }
}
