<?php

namespace App\Services\Fx;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class BanxicoService
{
    private string $serie = 'SF43718';

    public function getUsdMxn(): array
    {
        return Cache::remember('banxico_usd_mxn', now()->addMinutes(10), function () {
            $token = config('services.banxico.token');

            if (! $token) {
                throw new \RuntimeException('Falta configurar BANXICO_TOKEN');
            }

            $url = 'https://www.banxico.org.mx/SieAPIRest/service/v1/series/'
                .$this->serie
                .'/datos/oportuno';

            $response = Http::timeout(10)
                ->withHeaders([
                    'Bmx-Token' => $token,
                    'Accept' => 'application/json',
                ])
                ->get($url);

            if (! $response->successful()) {
                throw new \RuntimeException('Banxico no respondio correctamente');
            }

            $dato = $response->json('bmx.series.0.datos.0');

            if (! $dato) {
                throw new \RuntimeException('Banxico no regreso datos para USD/MXN');
            }

            return [
                'source' => 'BANXICO',
                'value' => (float) str_replace(',', '', $dato['dato']),
                'date' => $dato['fecha'],
            ];
        });
    }
}
