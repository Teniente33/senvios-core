<?php

namespace App\Services\Fx;

class CurrencyConversionService
{
    public function __construct(
        private BanxicoService $banxicoService
    ) {}

    public function usdToMxn(float $amountUsd): array
    {
        $fx = $this->banxicoService->getUsdMxn();

        $amountMxn = round($amountUsd * $fx['value'], 2);

        return [
            'amount_usd' => $amountUsd,
            'rate' => $fx['value'],
            'amount_mxn' => $amountMxn,
            'source' => $fx['source'],
            'date' => $fx['date'],
        ];
    }
}
