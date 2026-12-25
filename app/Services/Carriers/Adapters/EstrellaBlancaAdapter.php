<?php

namespace App\Services\Carriers\Adapters;

class EstrellaBlancaAdapter extends TariffProviderAdapter
{
    public function providerKey(): string
    {
        return 'estrella_blanca';
    }
}
