<?php

namespace App\Services\Carriers\Adapters;

class AmpmAdapter extends TariffProviderAdapter
{
    public function providerKey(): string
    {
        return 'ampm';
    }
}
