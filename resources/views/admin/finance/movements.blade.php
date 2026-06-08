@extends('layouts.app')

@section('content')
    <div class="container-fluid">

        <h1 class="mb-4">Movimientos Financieros</h1>

        <div class="card">
            <div class="card-header">Ledger global</div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Wallet</th>
                        <th>Usuario</th>
                        <th>Tipo</th>
                        <th>Dirección</th>
                        <th>Monto</th>
                        <th>Antes</th>
                        <th>Después</th>
                        <th>Notas</th>
                    </tr>
                    </thead>

                    <tbody>
                    @foreach($transactions as $transaction)
                        <tr>
                            <td>{{ $transaction->created_at?->format('d/m/Y H:i') }}</td>
                            <td>#{{ $transaction->wallet_id }}</td>
                            <td>{{ $transaction->wallet?->user?->email ?? '-' }}</td>
                            <td>{{ $transaction->type }}</td>
                            <td>{{ $transaction->direction }}</td>
                            <td>${{ number_format($transaction->amount, 2) }}</td>
                            <td>${{ number_format($transaction->balance_before, 2) }}</td>
                            <td>${{ number_format($transaction->balance_after, 2) }}</td>
                            <td>{{ $transaction->notes ?? '-' }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">
            {{ $transactions->links() }}
        </div>

    </div>
@endsection
