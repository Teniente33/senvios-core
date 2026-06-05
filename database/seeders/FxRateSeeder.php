<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FxRate;

class FxRateSeeder extends Seeder
{
    public function run(): void
    {
        $rates = [
            ['2026-05-27',17.1025],
            ['2026-05-28',17.1350],
            ['2026-05-29',17.1840],
            ['2026-05-30',17.2235],
            ['2026-05-31',17.2610],
            ['2026-06-01',17.3125],
            ['2026-06-02',17.3550],
            ['2026-06-03',17.4025],
            ['2026-06-04',17.4755],
            ['2026-06-05',17.4755],
        ];

        foreach ($rates as $rate) {

            FxRate::updateOrCreate(

                [
                    'currency_from' => 'USD',
                    'currency_to' => 'MXN',
                    'effective_date' => $rate[0],
                ],

                [
                    'source' => 'BANXICO',
                    'rate' => $rate[1],
                    'payload' => [
                        'source' => 'BANXICO',
                        'value' => $rate[1],
                        'date' => $rate[0],
                    ],
                ]
            );
        }
    }
}
