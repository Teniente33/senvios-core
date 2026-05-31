<?php

namespace App\Services\Quotes;

class QuoteService
{
    public function calculate(array $data): array
    {
        $weight = $data['weight'];

        $subtotal = $weight * 120;

        $fuel = $subtotal * 0.16;

        $total = $subtotal + $fuel;

        return [

            'subtotal' => $subtotal,
            'fuel_charge' => $fuel,
            'total' => $total

        ];
    }
}
