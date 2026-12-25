<?php

namespace App\Services\Carriers\Adapters;

class ZrAdapter extends TariffProviderAdapter
{
    public function providerKey(): string
    {
        return 'zr_soluciones';
    }
}
