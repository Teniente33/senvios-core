<?php

namespace App\Services\Fx;

use App\Models\FxRate;

class FxRateService
{
    public function latestUsdMxn(): ?FxRate
    {
        return FxRate::query()
            ->where('currency_from','USD')
            ->where('currency_to','MXN')
            ->latest('effective_date')
            ->first();
    }

    public function byDate(string $date): ?FxRate
    {
        return FxRate::query()
            ->where('currency_from','USD')
            ->where('currency_to','MXN')
            ->whereDate('effective_date',$date)
            ->first();
    }
}
