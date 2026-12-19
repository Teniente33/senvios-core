<?php

namespace App\Services\Customs;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class HsCodeService
{
    /**
     * Catálogo mínimo de respaldo para productos comunes.
     */
    protected array $fallback = [
        ['code' => '847130', 'description' => 'Portable automatic data processing machines (laptops)', 'keywords' => 'laptop computadora portatil notebook'],
        ['code' => '851713', 'description' => 'Smartphones', 'keywords' => 'smartphone celular telefono movil phone'],
        ['code' => '610910', 'description' => 'T-shirts, singlets and other vests, knitted or crocheted, of cotton', 'keywords' => 'playera camiseta t-shirt shirt ropa'],
        ['code' => '640399', 'description' => 'Footwear with outer soles of rubber, plastics or leather', 'keywords' => 'zapatos calzado tenis shoes footwear'],
        ['code' => '330499', 'description' => 'Beauty or make-up preparations and preparations for the care of the skin', 'keywords' => 'cosmeticos maquillaje crema belleza beauty'],
        ['code' => '950300', 'description' => 'Tricycles, scooters, pedal cars and similar wheeled toys; dolls; other toys', 'keywords' => 'juguetes juguete toys toy'],
        ['code' => '870899', 'description' => 'Parts and accessories of motor vehicles', 'keywords' => 'autopartes refacciones automotive parts'],
        ['code' => '090121', 'description' => 'Coffee, roasted, not decaffeinated', 'keywords' => 'cafe coffee'],
        ['code' => '220820', 'description' => 'Spirits obtained by distilling grape wine or grape marc (brandy, tequila)', 'keywords' => 'tequila bebidas alcoholicas'],
        ['code' => '940360', 'description' => 'Other wooden furniture', 'keywords' => 'muebles madera furniture wood'],
        ['code' => '420221', 'description' => 'Handbags with outer surface of leather or composition leather', 'keywords' => 'bolsa bolso cartera handbag bag'],
        ['code' => '711719', 'description' => 'Imitation jewellery of base metal', 'keywords' => 'joyeria bisuteria joyas jewellery jewelry'],
        ['code' => '850440', 'description' => 'Electrical static converters (chargers, adapters)', 'keywords' => 'cargador adaptador charger adapter electronica'],
        ['code' => '481910', 'description' => 'Cartons, boxes and cases of corrugated paper or paperboard', 'keywords' => 'caja carton empaque box packaging'],
        ['code' => '392690', 'description' => 'Other articles of plastics', 'keywords' => 'plastico articulos plastic'],
    ];

    /**
     * Busca códigos HS por descripción o por prefijo de código.
     *
     * @return array<int, array{code:string,description:string}>
     */
    public function search(string $query, int $limit = 8): array
    {
        $query = trim($query);

        if (mb_strlen($query) < 2) {
            return [];
        }

        $cacheKey = 'hs_search:'.mb_strtolower($query).':'.$limit;

        return Cache::remember($cacheKey, now()->addDays(7), function () use ($query, $limit) {
            try {
                $url = rtrim((string) config('services.hs_code.base_url'), '/').'/search';

                $response = Http::timeout((int) config('services.hs_code.timeout', 8))
                    ->acceptJson()
                    ->get($url, ['q' => $query]);

                if ($response->successful()) {
                    $rows = $response->json('data') ?? [];

                    $results = collect($rows)
                        ->map(function ($row) {
                            $code = preg_replace('/\D/', '', (string) ($row['hs6'] ?? $row['code'] ?? ''));

                            return [
                                'code' => $code,
                                'description' => trim((string) ($row['description'] ?? '')),
                            ];
                        })
                        ->filter(fn ($row) => $row['code'] !== '' && $row['description'] !== '')
                        ->unique('code')
                        ->take($limit)
                        ->values()
                        ->all();

                    if (count($results) > 0) {
                        return $results;
                    }
                }
            } catch (\Throwable $e) {
                Log::warning('HS code lookup failed: '.$e->getMessage(), ['query' => $query]);
            }

            return $this->fallbackSearch($query, $limit);
        });
    }

    protected function fallbackSearch(string $query, int $limit): array
    {
        $needle = Str::of($query)->lower()->ascii()->toString();
        $digits = preg_replace('/\D/', '', $query);

        return collect($this->fallback)
            ->filter(function ($item) use ($needle, $digits) {
                if ($digits !== '' && str_contains($item['code'], $digits)) {
                    return true;
                }

                return str_contains(Str::lower($item['keywords']), $needle)
                    || str_contains(Str::lower(Str::ascii($item['description'])), $needle);
            })
            ->map(fn ($item) => ['code' => $item['code'], 'description' => $item['description']])
            ->take($limit)
            ->values()
            ->all();
    }
}
