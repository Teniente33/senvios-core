@extends('layouts.app')

@section('content')

    <div class="container-fluid">

        <div class="page-header">

            <h1 class="page-title">
                Wallet
            </h1>

            <p class="text-muted">
                Gestión financiera de la cuenta
            </p>

        </div>

        @include('wallet.partials.wallet-kpis')

    </div>

@endsection
