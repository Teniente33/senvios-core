<?php

namespace App\Services\Carriers\Adapters;

class AfimexAdapter extends TariffProviderAdapter
{
    public function providerKey(): string
    {
        return 'afimex';
    }
}
