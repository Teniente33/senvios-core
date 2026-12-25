<?php

namespace App\Services\Carriers\Engine;

use App\Models\CarrierAccount;
use App\Models\CarrierProvider;
use App\Services\Carriers\Contracts\CarrierAdapterInterface;
use App\Services\Carriers\Engine\Exceptions\CarrierEngineException;

/**
 * Factory / registro de adaptadores. Los proveedores vienen de
 * config/carriers.php y pueden registrarse en tiempo de ejecución
 * (factory->register(...)) sin tocar el núcleo del motor.
 */
class AdapterFactory
{
    /** @var array<string, array<string, mixed>> */
    protected array $providers = [];

    public function __construct()
    {
        foreach ((array) config('carriers.providers', []) as $key => $meta) {
            if (is_array($meta)) {
                $this->providers[$key] = array_merge([
                    'key' => $key,
                    'name' => ucfirst($key),
                    'category' => 'direct',
                    'adapter' => null,
                    'enabled' => true,
                    'priority' => 100,
                ], $meta);
            }
        }
    }

    /**
     * Registra un proveedor nuevo sin modificar el código del motor.
     */
    public function register(string $key, string $adapterClass, array $meta = []): void
    {
        $this->providers[$key] = array_merge([
            'key' => $key,
            'name' => ucfirst($key),
            'category' => 'direct',
            'enabled' => true,
            'priority' => 100,
        ], $meta, ['adapter' => $adapterClass]);
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function providers(): array
    {
        return $this->providers;
    }

    public function has(string $providerKey): bool
    {
        return isset($this->providers[$providerKey]);
    }

    public function meta(string $providerKey): ?array
    {
        return $this->providers[$providerKey] ?? null;
    }

    public function adapterClass(string $providerKey): ?string
    {
        $class = $this->providers[$providerKey]['adapter'] ?? null;

        return is_string($class) && $class !== '' ? $class : null;
    }

    /**
     * Configuración efectiva del proveedor: base de config + override en BD.
     *
     * @return array<string, mixed>
     */
    public function effectiveConfig(string $providerKey): array
    {
        $meta = $this->providers[$providerKey] ?? [
            'key' => $providerKey,
            'name' => ucfirst($providerKey),
            'category' => 'direct',
            'adapter' => null,
            'enabled' => false,
            'priority' => 100,
        ];

        $row = CarrierProvider::where('provider_key', $providerKey)->first();

        if ($row) {
            $meta['name'] = $row->name ?: $meta['name'];
            $meta['category'] = $row->category ?: $meta['category'];
            $meta['enabled'] = (bool) $row->is_enabled;
            $meta['priority'] = (int) $row->priority;
            if (is_array($row->capabilities) && count($row->capabilities) > 0) {
                $meta['capabilities'] = $row->capabilities;
            }
        }

        return $meta;
    }

    public function isEnabled(string $providerKey): bool
    {
        return (bool) ($this->effectiveConfig($providerKey)['enabled'] ?? false);
    }

    /**
     * Capacidades efectivas del proveedor según su categoría y adaptador.
     *
     * @return array<int, string>
     */
    public function capabilitiesFor(string $providerKey): array
    {
        $meta = $this->effectiveConfig($providerKey);
        $adapterClass = $this->adapterClass($providerKey);

        $defaults = match (true) {
            $adapterClass === \App\Services\Carriers\Adapters\SkydropxAdapter::class => [
                CarrierAdapterInterface::CAP_QUOTE,
                CarrierAdapterInterface::CAP_LABEL,
                CarrierAdapterInterface::CAP_TRACKING,
                CarrierAdapterInterface::CAP_TEST,
            ],
            in_array($meta['category'] ?? 'direct', ['ground', 'own_logistics'], true) => [
                CarrierAdapterInterface::CAP_QUOTE,
                CarrierAdapterInterface::CAP_COVERAGE,
                CarrierAdapterInterface::CAP_LABEL,
                CarrierAdapterInterface::CAP_CANCEL,
                CarrierAdapterInterface::CAP_TEST,
            ],
            default => [
                CarrierAdapterInterface::CAP_QUOTE,
                CarrierAdapterInterface::CAP_COVERAGE,
                CarrierAdapterInterface::CAP_TEST,
            ],
        };

        $override = $meta['capabilities'] ?? null;

        if (is_array($override) && count($override) > 0) {
            $valid = array_values(array_intersect($defaults, $override));

            if (count($valid) > 0) {
                return $valid;
            }
        }

        return $defaults;
    }

    public function make(CarrierAccount $account): ?CarrierAdapterInterface
    {
        $key = (string) $account->carrier;
        $class = $this->adapterClass($key);

        if (! $class) {
            return null;
        }

        if (! class_exists($class)) {
            throw new CarrierEngineException("El adaptador {$class} del proveedor {$key} no existe.");
        }

        $adapter = new $class($account);

        if (! $adapter instanceof CarrierAdapterInterface) {
            throw new CarrierEngineException("El adaptador {$class} no implementa CarrierAdapterInterface.");
        }

        return $adapter;
    }

    public function makeForProvider(string $providerKey, CarrierAccount $account): ?CarrierAdapterInterface
    {
        if (! $this->has($providerKey)) {
            return null;
        }

        return $this->make($account);
    }
}
