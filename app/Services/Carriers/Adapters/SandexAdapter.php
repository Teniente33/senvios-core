<?php

namespace App\Services\Carriers\Adapters;

class SandexAdapter extends TariffProviderAdapter
{
    public function providerKey(): string
    {
        return 'sandex';
    }
}
