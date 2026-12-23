<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Skins\SkinService;
use Illuminate\Http\Request;

class AdminAppearanceController extends Controller
{
    public function index(SkinService $skins)
    {
        abort_unless($skins->enabled(), 404);

        return view('admin.appearance', [
            'organizations' => $skins->organizations(),
            'organizationSkins' => \App\Models\OrganizationSkin::query()->pluck('skin', 'organization'),
            'skins' => $skins->skins(),
        ]);
    }

    public function update(Request $request, SkinService $skins)
    {
        abort_unless($skins->enabled(), 404);

        $data = $request->validate([
            'organization' => ['required', 'string', 'max:255'],
            'skin' => ['required', 'in:classic,business'],
        ]);

        $organization = trim($data['organization']);
        if ($organization === '') {
            return back()->withErrors(['organization' => 'Indica el nombre de la organización.'])->withInput();
        }

        $skins->setOrganizationSkin($organization, $data['skin']);

        return back()->with('status', 'Skin de la organización actualizado.');
    }
}
