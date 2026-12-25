<?php

namespace App\Services\Carriers\Adapters;

class EstafetaAdapter extends TariffProviderAdapter
{
    public function providerKey(): string
    {
        return 'estafeta';
    }
}
