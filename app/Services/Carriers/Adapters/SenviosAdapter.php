<?php

namespace App\Services\Carriers\Adapters;

/**
 * Logística propia de Senvios: tarifa local, guía y cancelación locales.
 */
class SenviosAdapter extends TariffProviderAdapter
{
    public function providerKey(): string
    {
        return 'senvios';
    }
}
