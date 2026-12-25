<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CarrierAccount;
use App\Models\CarrierProvider;
use App\Services\Carriers\Contracts\CarrierAdapterInterface;
use App\Services\Carriers\Engine\AdapterFactory;
use App\Services\Carriers\Engine\CarrierIntegrationEngine;
use Illuminate\Http\Request;

class AdminCarrierController extends Controller
{
    public function index(AdapterFactory $factory)
    {
        $accounts = CarrierAccount::ordered()->get();

        $providers = [];

        foreach ($factory->providers() as $key => $meta) {
            $effective = $factory->effectiveConfig($key);
            $effective['capabilities'] = $factory->capabilitiesFor($key);
            $providers[$key] = $effective;
        }

        return view('admin.carriers', [
            'accounts' => $accounts,
            'carriers' => CarrierAccount::CARRIERS,
            'securityVerification' => CarrierAccount::SECURITY_VERIFICATION,
            'authNotes' => CarrierAccount::AUTH_NOTES,
            'logoFiles' => CarrierAccount::LOGO_FILES,
            'credentialFields' => CarrierAccount::CREDENTIAL_FIELDS,
            'providers' => $providers,
        ]);
    }

    public function providers(AdapterFactory $factory)
    {
        $providers = [];

        foreach ($factory->providers() as $key => $meta) {
            $effective = $factory->effectiveConfig($key);
            $effective['capabilities'] = $factory->capabilitiesFor($key);
            $providers[$key] = $effective;
        }

        return view('admin.carrier_providers', [
            'providers' => $providers,
            'allCapabilities' => [
                CarrierAdapterInterface::CAP_QUOTE,
                CarrierAdapterInterface::CAP_COVERAGE,
                CarrierAdapterInterface::CAP_LABEL,
                CarrierAdapterInterface::CAP_CANCEL,
                CarrierAdapterInterface::CAP_TRACKING,
                CarrierAdapterInterface::CAP_PICKUP,
                CarrierAdapterInterface::CAP_POD,
                CarrierAdapterInterface::CAP_TEST,
            ],
        ]);
    }

    public function updateProvider(Request $request, string $providerKey, AdapterFactory $factory)
    {
        abort_unless($factory->has($providerKey), 404);

        $data = $request->validate([
            'is_enabled' => ['nullable', 'boolean'],
            'priority' => ['nullable', 'integer', 'min:1', 'max:999'],
            'capabilities' => ['nullable', 'array'],
            'capabilities.*' => ['string', 'in:'.implode(',', [
                CarrierAdapterInterface::CAP_QUOTE,
                CarrierAdapterInterface::CAP_COVERAGE,
                CarrierAdapterInterface::CAP_LABEL,
                CarrierAdapterInterface::CAP_CANCEL,
                CarrierAdapterInterface::CAP_TRACKING,
                CarrierAdapterInterface::CAP_PICKUP,
                CarrierAdapterInterface::CAP_POD,
                CarrierAdapterInterface::CAP_TEST,
            ])],
        ]);

        $meta = $factory->meta($providerKey) ?? [];
        $effective = $factory->effectiveConfig($providerKey);

        $capabilities = $request->has('capabilities')
            ? array_values(array_unique($data['capabilities'] ?? []))
            : ($effective['capabilities'] ?? null);

        CarrierProvider::updateOrCreate(
            ['provider_key' => $providerKey],
            [
                'name' => (string) ($meta['name'] ?? $effective['name'] ?? $providerKey),
                'category' => (string) ($meta['category'] ?? $effective['category'] ?? 'direct'),
                'adapter' => $factory->adapterClass($providerKey),
                'is_enabled' => $request->boolean('is_enabled'),
                'priority' => (int) ($data['priority'] ?? $effective['priority'] ?? 100),
                'capabilities' => empty($capabilities) ? null : $capabilities,
            ]
        );

        return redirect()->route('admin.carriers.providers.index')
            ->with('status', 'Proveedor '.$providerKey.' actualizado.');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'carrier' => ['required', 'string', 'in:'.implode(',', array_keys(CarrierAccount::CARRIERS))],
            'api_key' => ['nullable', 'string', 'max:2000'],
            'credentials' => ['nullable', 'array'],
            'credentials.*' => ['nullable', 'string', 'max:2000'],
            'priority' => ['nullable', 'integer', 'min:1', 'max:999'],
            'environment' => ['nullable', 'in:sandbox,production'],
        ]);

        $data['is_active'] = true;
        $data['priority'] = (int) ($data['priority'] ?? 100);
        $data['environment'] = $data['environment'] ?? 'sandbox';
        $creds = $this->cleanCredentials($data['credentials'] ?? []);
        $data['credentials'] = $creds;
        if (empty($data['api_key']) && is_array($creds) && ! empty($creds['api_key'])) {
            $data['api_key'] = $creds['api_key'];
        }

        CarrierAccount::create($data);

        return back()->with('status', 'Cuenta '.$data['name'].' agregada. Ya participa en las cotizaciones.');
    }

    public function update(Request $request, CarrierAccount $carrierAccount)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'carrier' => ['required', 'string', 'in:'.implode(',', array_keys(CarrierAccount::CARRIERS))],
            'api_key' => ['nullable', 'string', 'max:2000'],
            'credentials' => ['nullable', 'array'],
            'credentials.*' => ['nullable', 'string', 'max:2000'],
            'priority' => ['nullable', 'integer', 'min:1', 'max:999'],
            'environment' => ['nullable', 'in:sandbox,production'],
        ]);

        if (empty($data['api_key'])) {
            unset($data['api_key']);
        }

        if (array_key_exists('priority', $data) && $data['priority'] === null) {
            unset($data['priority']);
        }

        if (array_key_exists('environment', $data) && $data['environment'] === null) {
            unset($data['environment']);
        }

        $newCredentials = $this->cleanCredentials($data['credentials'] ?? null);
        if ($newCredentials === null) {
            unset($data['credentials']);
        } else {
            // Fusiona con las existentes para no borrar campos no enviados.
            $merged = array_merge($carrierAccount->credentials ?? [], $newCredentials);
            // Elimina claves vacías.
            $merged = array_filter($merged, fn ($v) => $v !== null && $v !== '');
            $data['credentials'] = empty($merged) ? null : $merged;
        }

        if (empty($data['api_key']) && is_array($data['credentials'] ?? null) && ! empty(($data['credentials'] ?? [])['api_key'])) {
            $data['api_key'] = $data['credentials']['api_key'];
        }

        $carrierAccount->update($data);

        return redirect()->route('admin.carriers.index')
            ->with('status', 'Cuenta '.$data['name'].' actualizada.');
    }

    public function toggle(CarrierAccount $carrierAccount)
    {
        $carrierAccount->update(['is_active' => ! $carrierAccount->is_active]);

        return back()->with('status', $carrierAccount->name.($carrierAccount->is_active ? ' activada.' : ' desactivada.'));
    }

    public function destroy(CarrierAccount $carrierAccount)
    {
        $name = $carrierAccount->name;
        $carrierAccount->delete();

        return back()->with('status', 'Cuenta '.$name.' eliminada.');
    }

    /**
     * Prueba de conexión desde Superadmin. Guarda el resultado en la cuenta.
     */
    public function testConnection(Request $request, CarrierAccount $carrierAccount, CarrierIntegrationEngine $engine)
    {
        $result = $engine->testConnection($carrierAccount);

        if ($request->expectsJson()) {
            return response()->json($result->toArray(), $result->ok ? 200 : 422);
        }

        return back()->with(
            'status',
            ($result->ok ? 'Conexión correcta: ' : 'Error de conexión: ').$result->message
        );
    }

    /**
     * Limpia el arreglo de credenciales eliminando claves vacías.
     * Devuelve null si no se envió nada (para conservar las existentes en update).
     */
    protected function cleanCredentials(?array $credentials): ?array
    {
        if ($credentials === null) {
            return null;
        }

        $clean = [];
        foreach ($credentials as $key => $value) {
            if (is_string($value) && trim($value) !== '') {
                $clean[$key] = trim($value);
            }
        }

        return empty($clean) ? null : $clean;
    }
}
