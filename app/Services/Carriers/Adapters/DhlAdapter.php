<?php

namespace App\Services\Carriers\Adapters;

class DhlAdapter extends TariffProviderAdapter
{
    public function providerKey(): string
    {
        return 'dhl';
    }
}
