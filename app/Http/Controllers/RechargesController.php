<?php

namespace App\Http\Controllers;

use App\Models\recharges;
use App\Models\rechargesTransaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class recharges
sController extends Controller
{
    public function index(Request $request): View
    {
        $recharges = $this->rechargesFor($request->user());

        $recharges
s = $recharges->transactions()
            ->where('type', 'recharges
')
            ->latest()
            ->paginate(10);

        return view('recharges
s.index', [
            'recharges' => $recharges,
            'recharges
s' => $recharges
s,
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
            $recharges = recharges::where('user_id', $request->user()->id)
                ->lockForUpdate()
                ->first();

            if (! $recharges) {
                $recharges = recharges::create([
                    'user_id' => $request->user()->id,
                    'balance' => 0,
                    'currency' => 'MXN',
                    'status' => 'active',
                ]);
            }

            $amount = round((float) $validated['amount'], 2);
            $balanceBefore = (float) $recharges->balance;
            $balanceAfter = round($balanceBefore + $amount, 2);

            $recharges->update([
                'balance' => $balanceAfter,
            ]);

            rechargesTransaction::create([
                'recharges_id' => $recharges->id,
                'created_by' => $request->user()->id,
                'type' => 'recharges
',
                'direction' => 'credit',
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'currency' => $recharges->currency,
                'method' => $validated['method'],
                'reference' => $validated['reference'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        return redirect()
            ->route('recharges
s.index')
            ->with('status', 'Recarga registrada correctamente.');
    }

    private function rechargesFor($user): recharges
    {
        return recharges::firstOrCreate(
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
