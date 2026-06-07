<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $clients = Client::query()
            ->withCount(['contacts', 'addresses'])
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('legal_name', 'like', "%{$search}%")
                        ->orWhere('tax_id', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when($request->client_type, fn ($q) => $q->where('client_type', $request->client_type))
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $kpis = [
            'total' => Client::count(),
            'active' => Client::where('status', 'active')->count(),
            'inactive' => Client::where('status', 'inactive')->count(),
            'business' => Client::where('client_type', 'business')->count(),
            'individual' => Client::where('client_type', 'individual')->count(),
            'new_this_month' => Client::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
        ];

        return view('clients.index', compact('clients', 'kpis'));
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_type' => ['required', 'in:individual,business'],
            'legal_name' => ['required', 'string', 'max:180'],
            'tax_id' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],

            'country_id' => ['required', 'integer'],
            'state_id' => ['required', 'integer'],
            'municipality_id' => ['required', 'integer'],
            'postal_code_id' => ['required', 'integer'],
            'neighborhood_id' => ['nullable', 'integer'],
            'street' => ['required', 'string', 'max:180'],
            'external_number' => ['nullable', 'string', 'max:30'],
            'internal_number' => ['nullable', 'string', 'max:30'],
            'references' => ['nullable', 'string', 'max:255'],

            'contact_name' => ['required', 'string', 'max:255'],
            'contact_position' => ['nullable', 'string', 'max:255'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:255'],
        ]);

        $client = DB::transaction(function () use ($validated) {
            $client = Client::create([
                'company_id' => auth()->user()->company_id ?? 1,
                'client_type' => $validated['client_type'],
                'legal_name' => $validated['legal_name'],
                'tax_id' => $validated['tax_id'] ?? null,
                'email' => $validated['email'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'status' => 'active',
            ]);

            $address = Address::create([
                'country_id' => $validated['country_id'],
                'state_id' => $validated['state_id'],
                'municipality_id' => $validated['municipality_id'],
                'postal_code_id' => $validated['postal_code_id'],
                'neighborhood_id' => $validated['neighborhood_id'] ?? null,
                'street' => $validated['street'],
                'external_number' => $validated['external_number'] ?? null,
                'internal_number' => $validated['internal_number'] ?? null,
                'references' => $validated['references'] ?? null,
            ]);

            $client->addresses()->attach($address->id, [
                'label' => 'Fiscal',
                'is_default' => true,
            ]);

            $client->contacts()->create([
                'name' => $validated['contact_name'],
                'position' => $validated['contact_position'] ?? 'Contacto principal',
                'email' => $validated['contact_email'] ?? null,
                'phone' => $validated['contact_phone'] ?? null,
            ]);

            return $client;
        });

        return redirect()
            ->route('clients.show', $client)
            ->with('success', 'Cliente creado correctamente.');
    }

    public function show(Client $client)
    {
        $client->load(['contacts', 'addresses', 'documents']);

        $summary = [
            'addresses' => $client->addresses->count(),
            'contacts' => $client->contacts->count(),
            'documents' => $client->documents->count(),
            'shipments' => 0,
            'quotes' => 0,
            'wallet' => 'Próximamente',
        ];

        return view('clients.show', compact('client', 'summary'));
    }

    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $validated = $request->validate([
            'client_type' => ['required', 'in:individual,business'],
            'legal_name' => ['required', 'string', 'max:180'],
            'tax_id' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $client->update($validated);

        return redirect()
            ->route('clients.show', $client)
            ->with('success', 'Cliente actualizado correctamente.');
    }

    public function destroy(Client $client)
    {
        $client->update(['status' => 'inactive']);

        return redirect()
            ->route('clients.index')
            ->with('success', 'Cliente desactivado correctamente.');
    }
}
