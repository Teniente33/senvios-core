@extends('layouts.app')

@section('content')

    <div class="container-fluid">

        <h1>
            Movimientos Wallet
        </h1>

        <div class="card">

            <div class="table-responsive">

                <table class="table">

                    <thead>

                    <tr>
                        <th>Folio</th>
                        <th>Tipo</th>
                        <th>Monto</th>
                        <th>Saldo Antes</th>
                        <th>Saldo Después</th>
                        <th>Fecha</th>
                    </tr>

                    </thead>

                    <tbody>

                    @foreach($transactions as $transaction)

                        <tr>

                            <td>
                                {{ $transaction->transaction_number }}
                            </td>

                            <td>
                                {{ $transaction->type }}
                            </td>

                            <td>
                                ${{ number_format($transaction->amount,2) }}
                            </td>

                            <td>
                                ${{ number_format($transaction->balance_before,2) }}
                            </td>

                            <td>
                                ${{ number_format($transaction->balance_after,2) }}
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

    </div>

@endsection
