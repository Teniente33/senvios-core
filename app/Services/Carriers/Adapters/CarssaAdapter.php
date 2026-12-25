<?php

namespace App\Services\Carriers\Adapters;

class CarssaAdapter extends TariffProviderAdapter
{
    public function providerKey(): string
    {
        return 'carssa';
    }
}
