<?php

namespace App\Services\Carriers\Adapters;

class TresGuerrasAdapter extends TariffProviderAdapter
{
    public function providerKey(): string
    {
        return 'tres_guerras';
    }
}
