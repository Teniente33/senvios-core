<?php

namespace App\Services\Carriers\Adapters;

class NoventaMinutosAdapter extends TariffProviderAdapter
{
    public function providerKey(): string
    {
        return '99minutos';
    }
}
