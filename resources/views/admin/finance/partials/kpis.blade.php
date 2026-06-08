<div class="row">

    <div class="col-md-3">

        <div class="card">
            <div class="card-body">

                <h6>Saldo Plataforma</h6>

                <h3>
                    ${{ number_format($stats['total_balance'],2) }}
                </h3>

            </div>
        </div>

    </div>

    <div class="col-md-3">

        <div class="card">
            <div class="card-body">

                <h6>Wallets</h6>

                <h3>
                    {{ $stats['wallets_count'] }}
                </h3>

            </div>
        </div>

    </div>

    <div class="col-md-3">

        <div class="card">
            <div class="card-body">

                <h6>Total Recargado</h6>

                <h3>
                    ${{ number_format($stats['total_credits'],2) }}
                </h3>

            </div>
        </div>

    </div>

    <div class="col-md-3">

        <div class="card">
            <div class="card-body">

                <h6>Total Consumido</h6>

                <h3>
                    ${{ number_format($stats['total_debits'],2) }}
                </h3>

            </div>
        </div>

    </div>

</div>
