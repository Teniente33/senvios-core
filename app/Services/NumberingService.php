<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class NumberingService
{
    public function next(string $module): string
    {
        $config = config("senvios_numbers.{$module}");

        if (! $config) {
            throw new \InvalidArgumentException(
                "No existe configuración de numeración para el módulo: {$module}"
            );
        }

        $prefix = $config['prefix'];
        $padding = $config['padding'] ?? 6;
        $dateFormat = $config['date_format'] ?? null;

        $dateSegment = $dateFormat
            ? now()->format($dateFormat)
            : null;

        $sequenceCode = $dateSegment
            ? "{$module}:{$dateSegment}"
            : $module;

        return DB::transaction(function () use (
            $sequenceCode,
            $module,
            $prefix,
            $padding,
            $dateFormat,
            $dateSegment
        ) {
            $sequence = DB::table('number_sequences')
                ->where('code', $sequenceCode)
                ->lockForUpdate()
                ->first();

            if (! $sequence) {
                DB::table('number_sequences')->insert([
                    'code' => $sequenceCode,
                    'module' => $module,
                    'prefix' => $prefix,
                    'current_number' => 0,
                    'padding' => $padding,
                    'date_format' => $dateFormat,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $sequence = DB::table('number_sequences')
                    ->where('code', $sequenceCode)
                    ->lockForUpdate()
                    ->first();
            }

            $nextNumber = $sequence->current_number + 1;

            DB::table('number_sequences')
                ->where('id', $sequence->id)
                ->update([
                    'current_number' => $nextNumber,
                    'updated_at' => now(),
                ]);

            $number = str_pad(
                (string) $nextNumber,
                $padding,
                '0',
                STR_PAD_LEFT
            );

            if ($dateSegment) {
                return "{$prefix}-{$dateSegment}-{$number}";
            }

            return "{$prefix}-{$number}";
        });
    }

    public function preview(string $module): string
    {
        $config = config("senvios_numbers.{$module}");

        if (! $config) {
            return 'N/A';
        }

        $prefix = $config['prefix'];
        $padding = $config['padding'] ?? 6;
        $dateFormat = $config['date_format'] ?? null;

        $number = str_pad(
            '1',
            $padding,
            '0',
            STR_PAD_LEFT
        );

        if ($dateFormat) {
            return "{$prefix}-" . now()->format($dateFormat) . "-{$number}";
        }

        return "{$prefix}-{$number}";
    }
}
