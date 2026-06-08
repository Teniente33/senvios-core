<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreWalletRechargeRequest;
use App\Models\Wallet;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class WalletRechargeController extends Controller
{
    public function index(): View
    {
        $wallet = $this->walletFor(auth()->user());

        $recharges = $wallet->recharges()
            ->latest()
            ->paginate(10);

        return view('wallet.recharges', [
            'wallet' => $wallet,
            'recharges' => $recharges,
            'methods' => $this->methods(),
        ]);
    }

    public function store(StoreWalletRechargeRequest $request): RedirectResponse
    {
        $wallet = $this->walletFor($request->user());
        $validated = $request->validated();

        if ($request->hasFile('receipt_file')) {
            $validated['receipt_file'] = $request
                ->file('receipt_file')
                ->store('wallet-recharges', 'public');
        }

        $wallet->recharges()->create([
            'user_id' => $request->user()->id,
            'amount' => $validated['amount'],
            'method' => $validated['method'],
            'reference' => $validated['reference'] ?? null,
            'receipt_file' => $validated['receipt_file'] ?? null,
            'status' => 'pending',
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('wallet.recharges')
            ->with('status', 'Solicitud de recarga enviada para revision.');
    }

    private function walletFor($user): Wallet
    {
        return Wallet::firstOrCreate(
            ['user_id' => $user->id],
            [
                'wallet_number' => $this->walletNumber($user->id),
                'name' => 'Wallet '.$user->name,
                'currency' => 'MXN',
                'balance' => 0,
                'status' => 'active',
            ]
        );
    }

    private function walletNumber(int $userId): string
    {
        return 'WALLET-'.str_pad((string) $userId, 6, '0', STR_PAD_LEFT);
    }

    private function methods(): array
    {
        return [
            'spei' => 'SPEI',
            'transfer' => 'Transferencia',
            'card' => 'Tarjeta',
            'cash' => 'Efectivo',
        ];
    }
}
