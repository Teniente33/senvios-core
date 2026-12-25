<?php

namespace App\Services\Carriers\Adapters;

class LalamoveAdapter extends TariffProviderAdapter
{
    public function providerKey(): string
    {
        return 'lalamove';
    }
}
