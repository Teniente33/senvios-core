<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Skins\SkinService;
use Illuminate\Http\Request;

class AdminAppearanceController extends Controller
{
    public function index(SkinService $skins)
    {
        abort_unless($skins->enabled(), 404);

        return view('admin.appearance', [
            'skins' => $skins->skins(),
            'users' => User::query()->orderBy('name')->orderBy('email')->get(),
        ]);
    }

    public function updateUser(Request $request, SkinService $skins)
    {
        abort_unless($skins->enabled(), 404);

        $data = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'skin' => ['required', 'in:inherit,classic,business,corporativo'],
        ]);

        $user = User::findOrFail($data['user_id']);
        $skins->setUserPreference($user, $data['skin'] === 'inherit' ? null : $data['skin']);

        return back()->with('status', 'Skin del usuario actualizado.');
    }

}
