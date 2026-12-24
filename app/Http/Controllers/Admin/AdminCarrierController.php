<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CarrierAccount;
use Illuminate\Http\Request;

class AdminCarrierController extends Controller
{
    public function index()
    {
        $accounts = CarrierAccount::latest()->get();

        return view('admin.carriers', [
            'accounts' => $accounts,
            'carriers' => CarrierAccount::CARRIERS,
            'securityVerification' => CarrierAccount::SECURITY_VERIFICATION,
            'authNotes' => CarrierAccount::AUTH_NOTES,
            'logoFiles' => CarrierAccount::LOGO_FILES,
            'credentialFields' => CarrierAccount::CREDENTIAL_FIELDS,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'carrier' => ['required', 'string', 'in:'.implode(',', array_keys(CarrierAccount::CARRIERS))],
            'api_key' => ['nullable', 'string', 'max:2000'],
            'credentials' => ['nullable', 'array'],
            'credentials.*' => ['nullable', 'string', 'max:2000'],
        ]);

        $data['is_active'] = true;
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
        ]);

        if (empty($data['api_key'])) {
            unset($data['api_key']);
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
