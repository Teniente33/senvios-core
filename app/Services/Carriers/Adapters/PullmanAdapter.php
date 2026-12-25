<?php

namespace App\Services\Carriers\Adapters;

class PullmanAdapter extends TariffProviderAdapter
{
    public function providerKey(): string
    {
        return 'pullman';
    }
}
