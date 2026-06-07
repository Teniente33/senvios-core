<?php

namespace App\Http\Controllers;

use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RechargesController extends Controller
{
    public function index(Request $request): View
    {
        $wallet = $this->walletFor($request->user());

        $recharges = $wallet->transactions()
            ->where('type', 'recharge')
            ->latest()
            ->paginate(10);

        return view('recharges.index', [
            'wallet' => $wallet,
            'recharges' => $recharges,
            'methods' => $this->methods(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:1', 'max:999999.99'],
            'method' => ['required', 'string', 'in:cash,transfer,card,adjustment'],
            'reference' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($request, $validated): void {
            $wallet = Wallet::where('user_id', $request->user()->id)
                ->lockForUpdate()
                ->first();

            if (! $wallet) {
                $wallet = Wallet::create([
                    'user_id' => $request->user()->id,
                    'balance' => 0,
                    'currency' => 'MXN',
                    'status' => 'active',
                ]);
            }

            $amount = round((float) $validated['amount'], 2);
            $balanceBefore = (float) $wallet->balance;
            $balanceAfter = round($balanceBefore + $amount, 2);

            $wallet->update([
                'balance' => $balanceAfter,
            ]);

            WalletTransaction::create([
                'wallet_id' => $wallet->id,
                'created_by' => $request->user()->id,
                'type' => 'recharge',
                'direction' => 'credit',
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'currency' => $wallet->currency,
                'method' => $validated['method'],
                'reference' => $validated['reference'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        return redirect()
            ->route('recharges.index')
            ->with('status', 'Recarga registrada correctamente.');
    }

    private function walletFor($user): Wallet
    {
        return Wallet::firstOrCreate(
            ['user_id' => $user->id],
            ['balance' => 0, 'currency' => 'MXN', 'status' => 'active']
        );
    }

    private function methods(): array
    {
        return [
            'cash' => 'Efectivo',
            'transfer' => 'Transferencia',
            'card' => 'Tarjeta',
            'adjustment' => 'Ajuste interno',
        ];
    }
}
