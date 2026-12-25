<?php

namespace App\Services\Carriers;

use App\Services\Carriers\DTOs\QuoteResultDTO;
use App\Services\Carriers\DTOs\TrackingEventDTO;
use App\Support\LogisticsStatus;

/**
 * Normaliza respuestas de paqueterías: tarifas, eventos y estados.
 * Los estados usan el catálogo canónico de LogisticsStatus.
 */
class QuoteResponseNormalizer
{
    public static function normalizeStatus(?string $status): string
    {
        return LogisticsStatus::normalize($status);
    }

    public static function statusLabel(?string $status): string
    {
        return LogisticsStatus::label($status);
    }

    /**
     * Convierte importes de la API (string, int, float u objeto) a número.
     */
    public static function normalizePrice(mixed $value): float
    {
        if (is_numeric($value)) {
            return (float) $value;
        }

        if (is_array($value)) {
            foreach (['total', 'amount', 'value'] as $key) {
                if (isset($value[$key]) && is_numeric($value[$key])) {
                    return (float) $value[$key];
                }
            }

            return 0.0;
        }

        if (is_string($value)) {
            $clean = str_replace([',', '$', ' ', 'MXN', 'USD'], '', $value);

            return is_numeric($clean) ? (float) $clean : 0.0;
        }

        return 0.0;
    }

    /**
     * Normaliza una lista de eventos crudos a TrackingEventDTO.
     *
     * @param array<int, array<string, mixed>> $events
     * @return array<int, TrackingEventDTO>
     */
    public static function normalizeEvents(array $events): array
    {
        $result = [];

        foreach ($events as $event) {
            if (! is_array($event)) {
                continue;
            }

            $original = $event['status'] ?? $event['raw_status'] ?? null;

            $result[] = new TrackingEventDTO(
                status: self::normalizeStatus(is_string($original) ? $original : null),
                originalStatus: is_string($original) ? $original : null,
                description: isset($event['description']) ? (string) $event['description'] : null,
                location: isset($event['location']) ? (string) $event['location'] : null,
                occurredAt: isset($event['date']) ? (string) $event['date'] : (isset($event['occurred_at']) ? (string) $event['occurred_at'] : null),
                externalId: isset($event['id']) ? (string) $event['id'] : (isset($event['external_id']) ? (string) $event['external_id'] : null),
                raw: $event,
            );
        }

        return $result;
    }

    /**
     * Ordena tarifas normalizadas por precio ascendente.
     *
     * @param array<int, QuoteResultDTO> $quotes
     * @return array<int, QuoteResultDTO>
     */
    public static function sortQuotes(array $quotes): array
    {
        usort($quotes, fn (QuoteResultDTO $a, QuoteResultDTO $b) => $a->price <=> $b->price);

        return array_values($quotes);
    }
}
