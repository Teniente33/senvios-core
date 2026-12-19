<?php

namespace App\Http\Controllers;

use App\Models\StoreIntegration;
use Illuminate\Http\Request;

class StoreIntegrationController extends Controller
{
    private const STORES = ['shopify', 'woocommerce', 'tiendatube', 'wix', 'prestashop', 'mercadolibre', 'temu', 'walmart'];

    public function store(Request $request)
    {
        $data = $request->validate([
            'store' => ['required', 'string', 'in:' . implode(',', self::STORES)],
            'credentials' => ['nullable', 'array'],
        ]);

        $integration = StoreIntegration::updateOrCreate(
            ['user_id' => $request->user()->id, 'store' => $data['store']],
            ['status' => 'connected', 'credentials' => $data['credentials'] ?? []]
        );

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'id' => $integration->id, 'store' => $integration->store]);
        }

        return back()->with('status', 'Tienda conectada correctamente.');
    }

    public function destroy(Request $request, StoreIntegration $integration)
    {
        abort_unless($integration->user_id === $request->user()->id, 403);
        $integration->delete();

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return back()->with('status', 'Integración eliminada.');
    }
}
