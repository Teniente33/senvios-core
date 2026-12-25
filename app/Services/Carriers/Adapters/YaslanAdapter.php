<?php

namespace App\Services\Carriers\Adapters;

class YaslanAdapter extends TariffProviderAdapter
{
    public function providerKey(): string
    {
        return 'yaslan';
    }
}
