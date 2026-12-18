<?php

namespace App\Services\Carriers\Drivers;

use App\Models\CarrierAccount;
use App\Services\Carriers\Contracts\CarrierInterface;
use App\Services\Carriers\DTOs\QuoteResultDTO;

class ZRDriver implements CarrierInterface
{
    public function __construct(protected CarrierAccount $account) {}

    public function quote(array $payload): array
    {
        return [
            new QuoteResultDTO(
                carrier: $this->account->name,
                service: 'Carga aérea consolidada',
                price: 1280,
                delivery_time: '24-36 h',
                delivery_type: 'Aéreo',
                badge: 'Recomendado',
                logo: '123vuela.png',
                metadata: ['carrier_account_id' => $this->account->id, 'carrier' => $this->account->carrier],
                mode: 'Aéreo',
                eta_hours: 24,
                sla: 'Mañana 22:00',
                badge_type: 'best',
                logo_class: $this->account->logoClass()
            ),

            new QuoteResultDTO(
                carrier: $this->account->name,
                service: 'Terrestre 48h',
                price: 180,
                delivery_time: '48 h',
                delivery_type: 'Terrestre',
                badge: 'Mejor precio',
                logo: '123vuela.png',
                metadata: ['carrier_account_id' => $this->account->id, 'carrier' => $this->account->carrier],
                mode: 'Terrestre',
                eta_hours: 48,
                sla: 'Pasado mañana 18:00',
                badge_type: 'best',
                logo_class: $this->account->logoClass()
            ),

            new QuoteResultDTO(
                carrier: $this->account->name,
                service: 'Carga ligera',
                price: 150,
                delivery_time: '30 h',
                delivery_type: 'Terrestre',
                badge: 'Ideal paquete pequeño',
                logo: '123vuela.png',
                metadata: ['carrier_account_id' => $this->account->id, 'carrier' => $this->account->carrier],
                mode: 'Terrestre',
                eta_hours: 30,
                sla: 'Mañana 16:00',
                badge_type: 'best',
                logo_class: $this->account->logoClass()
            ),
        ];
    }

    public function createShipment(array $payload): array
    {
        return [];
    }

    public function track(string $trackingNumber): array
    {
        return [];
    }
}
