<?php

namespace App\Services\Carriers\Adapters;

class JytAdapter extends TariffProviderAdapter
{
    public function providerKey(): string
    {
        return 'jyt';
    }
}
