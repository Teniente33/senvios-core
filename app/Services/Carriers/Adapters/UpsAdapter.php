<?php

namespace App\Services\Carriers\Adapters;

class UpsAdapter extends TariffProviderAdapter
{
    public function providerKey(): string
    {
        return 'ups';
    }
}
