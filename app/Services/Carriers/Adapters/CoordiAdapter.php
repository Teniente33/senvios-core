<?php

namespace App\Services\Carriers\Adapters;

class CoordiAdapter extends TariffProviderAdapter
{
    public function providerKey(): string
    {
        return 'coordi';
    }
}
