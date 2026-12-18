<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Wallet;
use App\Models\WalletRecharge;
use App\Services\Wallet\WalletService;
use Illuminate\Http\Request;

class AdminWalletController extends Controller
{
    public function index()
    {
        $recharges = WalletRecharge::with('user')->latest()->paginate(20);
        $wallets = Wallet::with('user')->orderByDesc('balance')->take(20)->get();
        $users = User::orderBy('name')->get(['id', 'name', 'email']);

        return view('admin.wallet', compact('recharges', 'wallets', 'users'));
    }

    public function confirmRecharge(Request $request, WalletRecharge $recharge, WalletService $wallets)
    {
        if ($recharge->isPending()) {
            $wallets->markRechargePaid($recharge, [
                'confirmed_by' => $request->user()->id,
                'note' => 'Confirmado manualmente desde administración',
            ]);
        }

        return back()->with('status', 'Recarga '.$recharge->recharge_number.' confirmada. Saldo acreditado.');
    }

    /**
     * Abono manual de saldo (transferencia conciliada, cortesía o ajuste).
     */
    public function credit(Request $request, WalletService $wallets)
    {
        $max = (int) config('services.stp.max_recharge', 100000);

        $data = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'amount' => ['required', 'numeric', 'min:1', 'max:'.$max],
            'concept' => ['required', 'string', 'max:255'],
        ]);

        $user = User::findOrFail($data['user_id']);

        $wallets->credit(
            $user,
            (float) $data['amount'],
            $data['concept'],
            ['manual_by' => $request->user()->id]
        );

        return back()->with('status', 'Abonamos $'.number_format((float) $data['amount'], 2).' MXN al saldo de '.$user->name.'.');
    }
}
