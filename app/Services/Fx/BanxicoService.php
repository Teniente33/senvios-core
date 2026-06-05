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

            if (!$token) {
                throw new \Exception('Token Banxico no configurado en .env');
            }

            $url = "https://www.banxico.org.mx/SieAPIRest/service/v1/series/"
                . $this->serie
                . "/datos/oportuno";

            $response = Http::timeout(10)
                ->withHeaders([
                    'Bmx-Token' => $token,
                    'Accept' => 'application/json',
                ])
                ->get($url);

            if (!$response->successful()) {
                throw new \Exception('Banxico no respondió correctamente');
            }

            $json = $response->json();

            $dato = $json['bmx']['series'][0]['datos'][0] ?? null;

            if (!$dato || empty($dato['dato'])) {
                throw new \Exception('Banxico no devolvió dato USD/MXN');
            }

            return [
                'source' => 'BANXICO',
                'currency_from' => 'USD',
                'currency_to' => 'MXN',
                'value' => (float) str_replace(',', '', $dato['dato']),
                'date' => $dato['fecha'],
            ];
        });
    }
}
