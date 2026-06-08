<div class="card">

    <div class="table-responsive">

        <table class="table table-hover">

            <thead>

            <tr>

                <th>ID</th>
                <th>Usuario</th>
                <th>Email</th>
                <th>Saldo</th>
                <th>Recargado</th>
                <th>Consumido</th>
                <th>Última Recarga</th>

            </tr>

            </thead>

            <tbody>

            @foreach($wallets as $wallet)

                <tr>

                    <td>
                        {{ $wallet->id }}
                    </td>

                    <td>
                        {{ $wallet->user?->name }}
                    </td>

                    <td>
                        {{ $wallet->user?->email }}
                    </td>

                    <td>
                        ${{ number_format(
                            $wallet->balance,
                            2
                        ) }}
                    </td>

                    <td>
                        ${{ number_format(
                            $wallet->total_credits,
                            2
                        ) }}
                    </td>

                    <td>
                        ${{ number_format(
                            $wallet->total_debits,
                            2
                        ) }}
                    </td>

                    <td>

                        @if($wallet->last_recharge)

                            {{
                                $wallet
                                ->last_recharge
                                ->created_at
                                ->format('d/m/Y')
                            }}

                        @else

                            -

                        @endif

                    </td>

                </tr>

            @endforeach

            </tbody>

        </table>

    </div>

</div>
