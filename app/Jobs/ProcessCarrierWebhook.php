<?php

namespace App\Jobs;

use App\Models\CarrierWebhookEvent;
use App\Services\Carriers\Engine\CarrierIntegrationEngine;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

/**
 * Procesa en cola un evento de webhook de paquetería y sincroniza el envío.
 */
class ProcessCarrierWebhook implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public function __construct(public int $eventId)
    {
        $connection = config('carriers.engine.queue');
        if (is_string($connection) && $connection !== '') {
            $this->onConnection($connection);
        }
    }

    /**
     * @return array<int, int>
     */
    public function backoff(): array
    {
        return [10, 30, 60];
    }

    public function handle(CarrierIntegrationEngine $engine): void
    {
        $event = CarrierWebhookEvent::find($this->eventId);

        if (! $event) {
            return;
        }

        $engine->applyWebhookEvent($event);
    }
}
