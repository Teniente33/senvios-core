<?php

namespace App\Services\Customs;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class SatClaveProdServService
{
    public const CATALOG_NAME = 'c_ClaveProdServCP';

    public const CATALOG_VERSION = 'Carta Porte 3.1';

    public const CATALOG_PUBLISHED = '2024-12-13';

    public const CATALOG_TOTAL = 48757;

    protected string $file = 'data/sat/clave_prod_serv_cp_20241213.csv.gz';

    /**
     * Metadatos del catálogo oficial incluido.
     *
     * @return array{name:string,version:string,published:string,total:int}
     */
    public function meta(): array
    {
        return [
            'name' => self::CATALOG_NAME,
            'version' => self::CATALOG_VERSION,
            'published' => self::CATALOG_PUBLISHED,
            'total' => self::CATALOG_TOTAL,
        ];
    }

    /**
     * Busca claves por descripción, palabras similares o clave.
     *
     * @return array<int, array{code:string,description:string,keywords:string,hazardous:bool}>
     */
    public function search(string $query, int $limit = 15): array
    {
        $query = trim($query);

        if ($query === '') {
            return [];
        }

        $cacheKey = 'sat_cpscp_search:'.md5(mb_strtolower($query)).':'.$limit;

        return Cache::remember($cacheKey, now()->addDay(), function () use ($query, $limit) {
            $digits = preg_replace('/\D+/', '', $query);
            $hasLetters = (bool) preg_match('/\pL/u', $query);
            $textQuery = $this->normalize($query);

            $stopWords = ['de', 'del', 'la', 'el', 'los', 'las', 'y', 'o', 'para', 'con', 'en', 'un', 'una', 'por', 'al'];
            $tokens = array_values(array_filter(
                explode(' ', $textQuery),
                fn ($token) => $token !== '' && ! in_array($token, $stopWords, true)
            ));

            $isCodeQuery = ! $hasLetters && $digits !== '' && strlen($digits) <= 8;
            $paddedDigits = $isCodeQuery ? str_pad($digits, 8, '0', STR_PAD_LEFT) : '';
            $matches = [];

            foreach ($this->readRows() as $row) {
                $score = null;

                if ($isCodeQuery) {
                    if ($row['code'] === $paddedDigits) {
                        $score = 1000;
                    } elseif (str_starts_with($row['code'], $digits)) {
                        $score = 900 - (8 - strlen($digits));
                    } elseif (str_contains($row['code'], $digits)) {
                        $score = 500;
                    }
                }

                if ($score === null && count($tokens) > 0) {
                    $description = $this->normalize($row['description']);
                    $keywords = $this->normalize($row['keywords']);
                    $haystack = $description.' '.$keywords;

                    $allTokens = true;
                    $points = 0;

                    foreach ($tokens as $token) {
                        if (! str_contains($haystack, $token)) {
                            $allTokens = false;
                            break;
                        }

                        if ($this->containsWordStart($description, $token)) {
                            $points += 12;
                        } elseif ($this->containsWordStart($keywords, $token)) {
                            $points += 10;
                        } elseif (str_contains($description, $token)) {
                            $points += 5;
                        } else {
                            $points += 3;
                        }
                    }

                    if ($allTokens) {
                        $score = $points;

                        if ($textQuery !== '') {
                            if ($description === $textQuery) {
                                $score += 80;
                            } elseif (str_starts_with($description, $textQuery)) {
                                $score += 40;
                            } elseif ($this->containsWordStart($description, $textQuery)) {
                                $score += 25;
                            }

                            if (str_contains($keywords, $textQuery)) {
                                $score += 15;
                            }
                        }

                        $score -= min(10, (int) floor(strlen($description) / 50));
                    }
                }

                if ($score !== null) {
                    $matches[] = ['score' => $score, 'row' => $row];
                }
            }

            usort($matches, function ($a, $b) {
                return $b['score'] <=> $a['score'] ?: strcmp($a['row']['code'], $b['row']['code']);
            });

            return array_map(
                fn ($match) => $this->formatRow($match['row']),
                array_slice($matches, 0, $limit)
            );
        });
    }

    /**
     * Busca una clave exacta del catálogo.
     *
     * @return array{code:string,description:string,keywords:string,hazardous:bool}|null
     */
    public function find(string $code): ?array
    {
        $digits = preg_replace('/\D+/', '', $code);

        if ($digits === '' || strlen($digits) > 8) {
            return null;
        }

        $code = str_pad($digits, 8, '0', STR_PAD_LEFT);

        return Cache::remember('sat_cpscp_find:'.$code, now()->addDays(7), function () use ($code) {
            foreach ($this->readRows() as $row) {
                if ($row['code'] === $code) {
                    return $this->formatRow($row);
                }
            }

            return null;
        });
    }

    public function exists(string $code): bool
    {
        return $this->find($code) !== null;
    }

    /**
     * @return array{code:string,description:string,keywords:string,hazardous:bool}
     */
    protected function formatRow(array $row): array
    {
        return [
            'code' => $row['code'],
            'description' => $row['description'],
            'keywords' => $row['keywords'],
            'hazardous' => in_array(trim($row['hazardous']), ['1', '0,1'], true),
        ];
    }

    protected function containsWordStart(string $haystack, string $needle): bool
    {
        if ($needle === '') {
            return false;
        }

        return $haystack === $needle
            || str_starts_with($haystack, $needle.' ')
            || str_contains($haystack, ' '.$needle);
    }

    protected function normalize(string $value): string
    {
        $value = Str::of($value)->lower()->ascii()->toString();
        $value = preg_replace('/[^a-z0-9]+/', ' ', $value);

        return trim((string) $value);
    }

    /**
     * Lee el catálogo oficial comprimido fila por fila.
     *
     * @return \Generator<int, array{code:string,description:string,keywords:string,hazardous:string}>
     */
    protected function readRows(): \Generator
    {
        $path = resource_path($this->file);

        if (! is_file($path)) {
            return;
        }

        $handle = gzopen($path, 'rb');

        if (! $handle) {
            return;
        }

        $first = true;

        while (($row = fgetcsv($handle, 0, ',', '"', '')) !== false) {
            if ($first) {
                $first = false;

                if (($row[0] ?? '') === 'code') {
                    continue;
                }
            }

            if (count($row) < 4) {
                continue;
            }

            yield [
                'code' => (string) $row[0],
                'description' => (string) $row[1],
                'keywords' => (string) $row[2],
                'hazardous' => (string) $row[3],
            ];
        }

        gzclose($handle);
    }
}
