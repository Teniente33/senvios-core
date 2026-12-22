<?php

namespace App\Http\Controllers;

use App\Models\BillingProfile;
use Illuminate\Http\Request;

class BillingController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $profile = $user->billingProfile()->first();

        return view('wallet.billing', [
            'profile' => $profile,
            'personTypes' => ['fisica' => 'Persona física', 'moral' => 'Persona moral'],
            'taxRegimes' => BillingProfile::taxRegimes(),
            'paymentMethods' => BillingProfile::paymentMethods(),
            'cfdiUses' => BillingProfile::cfdiUses(),
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'person_type' => ['required', 'in:fisica,moral'],
            'rfc' => ['required', 'string', 'min:12', 'max:13', 'regex:/^[A-Za-zÑ&]{3,4}\d{6}[A-Za-z0-9]{3}$/'],
            'legal_name' => ['required', 'string', 'max:255'],
            'tax_regime' => ['required', 'string', 'max:10'],
            'payment_method' => ['nullable', 'string', 'max:10'],
            'cfdi_use' => ['nullable', 'string', 'max:10'],
            'street' => ['required', 'string', 'max:255'],
            'postal_code' => ['required', 'digits:5'],
            'auto_invoice' => ['nullable', 'boolean'],
            'auto_invoice_mode' => ['required', 'in:recharge,monthly'],
        ], [
            'rfc.regex' => 'El RFC no tiene un formato válido. Debe tener 12 caracteres (moral) o 13 (física).',
            'postal_code.digits' => 'El código postal debe tener 5 dígitos.',
        ]);

        $data['rfc'] = strtoupper($data['rfc']);
        $data['auto_invoice'] = $request->boolean('auto_invoice');
        unset($data['user_id']);

        $user->billingProfile()->updateOrCreate(['user_id' => $user->id], $data);

        return redirect()->route('wallet.billing')
            ->with('status', 'Datos de facturación guardados.');
    }
}
