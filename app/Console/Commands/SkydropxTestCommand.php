<?php

namespace App\Console\Commands;

use App\Models\CarrierAccount;
use App\Services\Carriers\SkydropxService;
use Illuminate\Console\Command;

class SkydropxTestCommand extends Command
{
    protected $signature = 'skydropx:test
        {--quote : Hace una cotización de prueba en el ambiente configurado}
        {--account= : ID de la cuenta SkydropX a usar (por defecto la primera activa)}';

    protected $description = 'Prueba la conexión con SkydropX (token y, opcionalmente, una cotización)';

    public function handle(): int
    {
        $account = null;

        if ($this->option('account')) {
            $account = CarrierAccount::where('carrier', 'skydropx')->find((int) $this->option('account'));
            if (! $account) {
                $this->error('No se encontró la cuenta SkydropX con ese ID.');

                return self::FAILURE;
            }
        } else {
            $account = CarrierAccount::where('carrier', 'skydropx')->where('is_active', true)->first();
        }

        $service = new SkydropxService($account);
        $this->info('Modo: '.($service->isSandbox() ? 'sandbox' : 'production'));
        $this->info('URL: '.$service->baseUrl());

        if (! $service->hasCredentials()) {
            $this->error('Faltan credenciales. Captura "client_id:client_secret" en la cuenta SkydropX o define SKYDROPX_CLIENT_ID y SKYDROPX_CLIENT_SECRET.');

            return self::FAILURE;
        }

        try {
            $connection = $service->testConnection();
            $this->info('Token OK ('.$connection['token'].')');
        } catch (\Throwable $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        if (! $this->option('quote')) {
            return self::SUCCESS;
        }

        try {
            $rates = $service->quote([
                'origin_country' => 'MX',
                'origin_zip' => '62000',
                'origin_state' => 'Morelos',
                'origin_city' => 'Cuernavaca',
                'origin_colony' => 'Centro',
                'destination_country' => 'MX',
                'destination_zip' => '64000',
                'destination_state' => 'Nuevo León',
                'destination_city' => 'Monterrey',
                'destination_colony' => 'Monterrey Centro',
                'weight' => 2,
                'length' => 20,
                'width' => 15,
                'height' => 10,
                'declared_value' => 500,
            ]);
        } catch (\Throwable $e) {
            $this->error('Cotización: '.$e->getMessage());

            return self::FAILURE;
        }

        if (count($rates) === 0) {
            $this->warn('La cotización no devolvió tarifas.');

            return self::SUCCESS;
        }

        $this->table(
            ['Paquetería', 'Servicio', 'Total', 'Moneda', 'Días', 'Rate ID'],
            array_map(fn ($r) => [
                $r['provider'],
                $r['service'],
                number_format($r['total'], 2),
                $r['currency'],
                $r['days'] ?? '—',
                $r['rate_id'],
            ], $rates)
        );

        return self::SUCCESS;
    }
}
