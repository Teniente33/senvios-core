<?php

namespace App\Services\Fx;


use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class BanxicoService
{
    private string $serie = 'SF43718';

    public function getUsdMxn(): array
    {
        return Cache::remember(
            'banxico_usd_mxn',
            now()->addMinutes(10),
            function () {

                $token = config('services.banxico.token');

                $url =
                    "https://www.banxico.org.mx/SieAPIRest/service/v1/series/"
                    .$this->serie
                    ."/datos/oportuno";

                $response = Http::timeout(10)->withHeaders([
                    'Bmx-Token' => $token,
                    'Accept' => 'application/json',
                ])->get($url);

                if (!$response->successful()) {
                    throw new \Exception('Banxico no respondió correctamente');
                }

                $json = $response->json();

                $dato =
                    $json['bmx']['series'][0]['datos'][0] ?? null;

                if (!$dato) {
                    throw new \Exception('No se encontraron datos');
                }

                return [
                    'source' => 'BANXICO',
                    'value' => (float)$dato['dato'],
                    'date' => $dato['fecha'],
                ];
            }
        );
    }
}
