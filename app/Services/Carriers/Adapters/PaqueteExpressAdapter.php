<?php

namespace App\Services\Carriers\Adapters;

class PaqueteExpressAdapter extends TariffProviderAdapter
{
    public function providerKey(): string
    {
        return 'paquete_express';
    }
}
