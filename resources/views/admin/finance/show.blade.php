@extends('layouts.app')

@section('content')

    <div class="container-fluid">

        <h1>
            Wallet #{{ $wallet->id }}
        </h1>

        <div class="card mb-4">

            <div class="card-body">

                <h4>
                    {{ $wallet->user?->name }}
                </h4>

                <p>
                    {{ $wallet->user?->email }}
                </p>

                <h2>
                    ${{ number_format($wallet->balance,2) }}
                </h2>

            </div>

        </div>

        <div class="card">

            <div class="card-header">
                Movimientos
            </div>

            <table class="table">

                <thead>
                <tr>
                    <th>Tipo</th>
                    <th>Dirección</th>
                    <th>Monto</th>
                    <th>Fecha</th>
                </tr>
                </thead>

                <tbody>

                @foreach($wallet->transactions as $transaction)

                    <tr>

                        <td>{{ $transaction->type }}</td>

                        <td>{{ $transaction->direction }}</td>

                        <td>
                            ${{ number_format($transaction->amount,2) }}
                        </td>

                        <td>
                            {{ $transaction->created_at }}
                        </td>

                    </tr>

                @endforeach

                </tbody>

            </table>

        </div>

    </div>

@endsection
