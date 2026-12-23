<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OrganizationModule;
use App\Services\Logistics\LogisticsAccess;
use Illuminate\Http\Request;

class AdminLogisticsController extends Controller
{
    public function index(LogisticsAccess $access)
    {
        abort_unless((bool) config('senvios.features.logistics', false), 404);

        $organizations = $access->organizations();
        $enabled = OrganizationModule::query()
            ->where('module', 'logistics')
            ->pluck('enabled', 'organization');

        return view('admin.logistics', [
            'organizations' => $organizations,
            'enabled' => $enabled,
        ]);
    }

    public function update(Request $request, LogisticsAccess $access)
    {
        abort_unless((bool) config('senvios.features.logistics', false), 404);

        $data = $request->validate([
            'organization' => ['required', 'string', 'max:255'],
            'enabled' => ['nullable', 'boolean'],
        ]);

        $organization = trim($data['organization']);
        $isEnabled = (bool) ($data['enabled'] ?? false);

        OrganizationModule::updateOrCreate(
            ['organization' => $organization, 'module' => 'logistics'],
            ['enabled' => $isEnabled]
        );

        return redirect()->route('admin.logistics.index')->with('status', 'Configuración actualizada.');
    }
}