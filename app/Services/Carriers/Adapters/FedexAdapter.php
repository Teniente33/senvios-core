<?php

namespace App\Services\Carriers\Adapters;

class FedexAdapter extends TariffProviderAdapter
{
    public function providerKey(): string
    {
        return 'fedex';
    }
}
