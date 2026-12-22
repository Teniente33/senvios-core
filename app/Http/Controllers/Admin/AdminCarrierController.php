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
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'carrier' => ['required', 'string', 'in:'.implode(',', array_keys(CarrierAccount::CARRIERS))],
            'api_key' => ['nullable', 'string', 'max:2000'],
        ]);

        $data['is_active'] = true;
        $data['api_key'] = $data['api_key'] ?? null;

        CarrierAccount::create($data);

        return back()->with('status', 'Cuenta '.$data['name'].' agregada. Ya participa en las cotizaciones.');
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
}
