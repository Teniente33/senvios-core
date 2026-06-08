<?php

namespace App\Http\Controllers;

use App\Http\Requests\WalletRechargeRequest;
use App\Models\WalletRecharge;
use Illuminate\Http\Request;
use App\Models\User;
use App\Notifications\WalletRechargeRequested;
class WalletRechargeController extends Controller
{
    public function index()
    {
        $recharges = auth()
            ->user()
            ->recharges()
            ->latest()
            ->paginate(20);

        return view(
            'wallet.recharges.index',
            compact('recharges')
        );
    }

    public function create()
    {
        return view(
            'wallet.recharges.create'
        );
    }

    public function store(
        WalletRechargeRequest $request
    )



    {
        $user = auth()->user();

        $receiptFile = null;

        if (
            $request->hasFile(
                'receipt_file'
            )
        ) {
            $receiptFile = $request
                ->file('receipt_file')
                ->store(
                    'wallet-recharges',
                    'public'
                );
        }

        WalletRecharge::create([

            'wallet_id' =>
                $user->wallet->id,

            'user_id' =>
                $user->id,

            'amount' =>
                $request->amount,

            'method' =>
                'spei',

            'reference' =>
                $request->reference,

            'receipt_file' =>
                $receiptFile,

            'status' =>
                'pending',

            'notes' =>
                $request->notes

        ]);

        return redirect()
            ->route(
                'wallet.recharges.index'
            )
            ->with(
                'success',
                'Solicitud enviada correctamente'
            );
    }
}
