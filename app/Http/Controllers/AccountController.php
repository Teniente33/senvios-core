<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AccountController extends Controller
{
    public function index(Request $request)
    {
        return view('account.index', ['user' => $request->user()]);
    }

    public function updateProfile(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'company' => ['nullable','string','max:255'],
            'email' => ['required','email','max:255'],
            'phone' => ['nullable','string','max:40'],
        ]);
        $user = $request->user();
        $user->fill($data);
        if ($user->isDirty('email')) { $user->email_verified_at = null; }
        $user->save();
        return back()->with('status','Perfil actualizado.');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required','current_password'],
            'password' => ['required','confirmed', Password::defaults()],
        ]);
        $request->user()->update(['password' => Hash::make($data['password'])]);
        return back()->with('status','Contraseña actualizada.');
    }

    public function updateNotifications(Request $request)
    {
        $prefs = $request->only([
            'link_completed','weekly_summary','order_edited','support_reply',
        ]);
        foreach (['link_completed','weekly_summary','order_edited','support_reply'] as $k) {
            $prefs[$k] = (bool) ($prefs[$k] ?? false);
        }
        $request->user()->update(['notification_preferences' => $prefs]);
        return back()->with('status','Notificaciones guardadas.');
    }
}
