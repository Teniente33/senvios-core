<?php

namespace App\Services\Carriers\Adapters;

class PuntoPostAdapter extends TariffProviderAdapter
{
    public function providerKey(): string
    {
        return 'punto_post';
    }
}
