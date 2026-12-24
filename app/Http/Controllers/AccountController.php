<?php
namespace App\Http\Controllers;
use App\Models\UserAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AccountController extends Controller
{
    public function index(Request $request)
    {
        return view('account.profile', ['user' => $request->user()]);
    }

    public function security(Request $request)
    {
        return view('account.security', ['user' => $request->user()]);
    }

    public function addresses(Request $request)
    {
        $user = $request->user();
        $addresses = UserAddress::where('user_id', $user->id)->latest()->get();

        return view('account.addresses', ['user' => $user, 'addresses' => $addresses]);
    }

    public function notifications(Request $request)
    {
        return view('account.notifications', ['user' => $request->user()]);
    }

    public function printing(Request $request)
    {
        return view('account.printing', ['user' => $request->user()]);
    }

    public function updatePrinting(Request $request)
    {
        $data = $request->validate([
            'print_format' => ['required', 'in:letter,thermal'],
            'print_order_detail' => ['nullable', 'boolean'],
        ]);

        $request->user()->update([
            'print_format' => $data['print_format'],
            'print_order_detail' => $request->boolean('print_order_detail'),
        ]);

        return back()->with('status', 'Preferencias de impresión guardadas.');
    }

    public function storeAddress(Request $request)
    {
        $data = $this->validateAddress($request);

        $payload = array_merge([
            'type' => 'receiver',
            'country' => 'MX',
            'delivery_type' => 'domicilio',
        ], array_filter($data, fn ($value) => $value !== null), [
            'user_id' => $request->user()->id,
        ]);

        $address = UserAddress::create($payload);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'address' => $address], 201);
        }

        return back()->with('status', 'Dirección guardada.');
    }

    public function updateAddress(Request $request, UserAddress $address)
    {
        abort_unless($address->user_id === $request->user()->id, 403);

        $data = $this->validateAddress($request);

        $address->fill(array_merge([
            'type' => $address->type ?: 'receiver',
            'country' => $address->country ?: 'MX',
            'delivery_type' => $address->delivery_type ?: 'domicilio',
        ], $data));
        foreach (['company', 'phone', 'email', 'rfc', 'interior', 'references', 'additional_info'] as $optional) {
            if ($request->exists($optional) && $request->input($optional) === null) {
                $address->{$optional} = null;
            }
        }
        $address->save();

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'address' => $address]);
        }

        return back()->with('status', 'Dirección actualizada.');
    }

    protected function validateAddress(Request $request): array
    {
        return $request->validate([
            'type' => ['nullable', 'in:sender,receiver'],
            'name' => ['required', 'string', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:255'],
            'rfc' => ['nullable', 'string', 'max:20'],
            'delivery_type' => ['nullable', 'string', 'max:30'],
            'country' => ['nullable', 'string', 'max:5'],
            'address' => ['required', 'string', 'max:255'],
            'interior' => ['nullable', 'string', 'max:50'],
            'postal_code' => ['required', 'string', 'max:10'],
            'colony' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'state' => ['required', 'string', 'max:255'],
            'references' => ['nullable', 'string', 'max:255'],
            'additional_info' => ['nullable', 'string', 'max:255'],
        ]);
    }

    public function destroyAddress(Request $request, UserAddress $address)
    {
        abort_unless($address->user_id === $request->user()->id, 403);

        $address->delete();

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return back()->with('status', 'Dirección eliminada.');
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

    public function generateApiToken(Request $request)
    {
        $plain = $request->user()->generateApiToken();

        return back()
            ->with('status', 'API key generada. Cópiala ahora, no se volverá a mostrar.')
            ->with('api_token_plain', $plain);
    }

    public function revokeApiToken(Request $request)
    {
        $request->user()->revokeApiToken();

        return back()->with('status', 'API key revocada.');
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
