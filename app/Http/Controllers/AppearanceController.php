<?php

namespace App\Http\Controllers;

use App\Services\Skins\SkinService;
use Illuminate\Http\Request;

class AppearanceController extends Controller
{
    public function index(Request $request, SkinService $skins)
    {
        abort_unless($skins->enabled(), 404);

        $user = $request->user();
        $company = trim((string) $user->company);
        $organizationSkin = $company !== '' ? $skins->organizationSkin($company) : null;

        return view('account.appearance', [
            'user' => $user,
            'company' => $company,
            'organizationSkin' => $organizationSkin,
            'skins' => $skins->skins(),
            'resolvedSkin' => $skins->resolve($user),
        ]);
    }

    public function update(Request $request, SkinService $skins)
    {
        abort_unless($skins->enabled(), 404);

        $data = $request->validate([
            'skin' => ['required', 'in:inherit,classic,business,corporativo'],
        ]);

        $skins->setUserPreference($request->user(), $data['skin'] === 'inherit' ? null : $data['skin']);

        return back()->with('status', 'Apariencia guardada correctamente.');
    }
}
