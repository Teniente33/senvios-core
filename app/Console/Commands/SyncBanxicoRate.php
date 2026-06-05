<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

use App\Models\FxRate;

use App\Services\Fx\BanxicoService;

class SyncBanxicoRate extends Command
{
    protected $signature =
        'fx:sync-banxico';

    protected $description =
        'Guardar USD MXN historico Banxico';

    public function handle(
        BanxicoService $banxico
    )
    {
        $fx =
            $banxico->getUsdMxn();

        FxRate::updateOrCreate(

            [

                'currency_from' => 'USD',

                'currency_to' => 'MXN',

                'effective_date' =>
                    now()->toDateString(),
            ],

            [

                'source' =>
                    $fx['source'],

                'rate' =>
                    $fx['value'],

                'payload' =>
                    $fx,
            ]
        );

        $this->info(
            'Tipo de cambio guardado correctamente'
        );

        return self::SUCCESS;
    }
}
