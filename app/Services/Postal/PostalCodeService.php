<?php

namespace App\Services\Postal;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PostalCodeService
{
    /**
     * Países soportados por el proveedor internacional (Zippopotam).
     */
    protected array $intlCountries = ['US', 'CA', 'CO', 'GB', 'DE', 'FR', 'ES', 'IT', 'AU', 'NL', 'BR', 'AR', 'PT'];

    /**
     * Vecindarios/conocidos por ZIP para países sin detalle de colonias en el proveedor.
     */
    protected array $usNeighborhoods = [
        '84104' => ['Glendale', 'Poplar Grove', 'Gateway District'],
    ];

    /**
     * Catálogo mínimo de respaldo si la API externa no responde.
     */
    protected array $fallback = [
        'MX:62000' => ['city' => 'Cuernavaca', 'municipality' => 'Cuernavaca', 'state' => 'Morelos', 'colonies' => ['Centro', 'Las Palmas', 'Vista Hermosa', 'Lomas de la Selva', 'Lomas de Tetela']],
        'MX:64000' => ['city' => 'Monterrey', 'municipality' => 'Monterrey', 'state' => 'Nuevo León', 'colonies' => ['Monterrey Centro', 'Centro', 'Obispado', 'Independencia', 'Mitre']],
        'MX:06700' => ['city' => 'Ciudad de México', 'municipality' => 'Cuauhtémoc', 'state' => 'Ciudad de México', 'colonies' => ['Roma Norte', 'Condesa', 'Hipódromo']],
        'MX:06600' => ['city' => 'Ciudad de México', 'municipality' => 'Cuauhtémoc', 'state' => 'Ciudad de México', 'colonies' => ['Juárez', 'Zona Rosa', 'Cuauhtémoc', 'Roma Norte']],
        'MX:44100' => ['city' => 'Guadalajara', 'municipality' => 'Guadalajara', 'state' => 'Jalisco', 'colonies' => ['Centro', 'Mexicaltzingo', 'Analco', 'San Juan de Dios']],
        'US:77001' => ['city' => 'Houston', 'municipality' => 'Houston', 'state' => 'Texas', 'colonies' => []],
        'US:10001' => ['city' => 'New York', 'municipality' => 'New York', 'state' => 'New York', 'colonies' => []],
        'US:84104' => ['city' => 'Salt Lake City', 'municipality' => 'Salt Lake City', 'state' => 'Utah', 'colonies' => ['Glendale', 'Poplar Grove', 'Gateway District']],
    ];

    /**
     * Busca colonias, ciudad y estado a partir del código postal.
     *
     * @return array{postal_code:string,country:string,city:string,municipality:string,state:string,colonies:array<int,string>,source:string}|null
     */
    public function lookup(string $postalCode, string $country = 'MX'): ?array
    {
        $postalCode = trim($postalCode);
        $country = strtoupper(trim($country)) ?: 'MX';

        if ($postalCode === '') {
            return null;
        }

        if ($country === 'MX' && ! preg_match('/^\d{5}$/', $postalCode)) {
            return null;
        }

        $cacheKey = 'postal_lookup:'.$country.':'.$postalCode;

        return Cache::remember($cacheKey, now()->addDay(), function () use ($postalCode, $country) {
            try {
                $result = $country === 'MX'
                    ? $this->fetchMexico($postalCode)
                    : $this->fetchInternational($postalCode, $country);

                if ($result !== null) {
                    return $result;
                }
            } catch (\Throwable $e) {
                Log::warning('Postal code lookup failed: '.$e->getMessage(), [
                    'postal_code' => $postalCode,
                    'country' => $country,
                ]);
            }

            return $this->fallbackResult($postalCode, $country);
        });
    }

    protected function fetchMexico(string $postalCode): ?array
    {
        $url = config('services.postal.sepomex_url');

        $response = Http::timeout((int) config('services.postal.timeout', 8))
            ->acceptJson()
            ->get($url, ['zip_code' => $postalCode, 'per_page' => 100]);

        if (! $response->successful()) {
            return null;
        }

        $rows = $response->json('zip_codes') ?? [];

        if (! is_array($rows) || count($rows) === 0) {
            return null;
        }

        $colonies = collect($rows)
            ->map(fn ($row) => trim((string) ($row['d_asenta'] ?? '')))
            ->filter()
            ->unique()
            ->values()
            ->all();

        $first = $rows[0] ?? [];
        $municipality = trim((string) ($first['d_mnpio'] ?? ''));
        $city = trim((string) ($first['d_ciudad'] ?? '')) ?: $municipality;
        $state = trim((string) ($first['d_estado'] ?? ''));

        return [
            'postal_code' => $postalCode,
            'country' => 'MX',
            'city' => $city,
            'municipality' => $municipality,
            'state' => $state,
            'colonies' => $colonies,
            'source' => 'sepomex',
        ];
    }

    protected function fetchInternational(string $postalCode, string $country): ?array
    {
        if (! in_array($country, $this->intlCountries, true)) {
            return null;
        }

        $url = rtrim((string) config('services.postal.zippopotam_url'), '/').'/'.strtolower($country).'/'.rawurlencode($postalCode);

        $response = Http::timeout((int) config('services.postal.timeout', 8))
            ->acceptJson()
            ->get($url);

        if (! $response->successful()) {
            return null;
        }

        $places = $response->json('places') ?? [];

        if (! is_array($places) || count($places) === 0) {
            return null;
        }

        $city = trim((string) ($places[0]['place name'] ?? ''));
        $state = trim((string) ($places[0]['state'] ?? ''));

        $colonies = $this->usNeighborhoods[$postalCode] ?? [];

        return [
            'postal_code' => $postalCode,
            'country' => strtoupper((string) ($response->json('country abbreviation') ?? $country)),
            'city' => $city,
            'municipality' => $city,
            'state' => $state,
            'colonies' => $colonies,
            'source' => 'zippopotam',
        ];
    }

    protected function fallbackResult(string $postalCode, string $country): ?array
    {
        $key = $country.':'.$postalCode;

        if (! isset($this->fallback[$key])) {
            return null;
        }

        $data = $this->fallback[$key];

        return [
            'postal_code' => $postalCode,
            'country' => $country,
            'city' => $data['city'],
            'municipality' => $data['municipality'],
            'state' => $data['state'],
            'colonies' => $data['colonies'],
            'source' => 'fallback',
        ];
    }
}
