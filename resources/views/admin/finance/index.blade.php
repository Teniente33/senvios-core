@extends('layouts.app')

@section('content')

    <div class="container-fluid">

        <h1 class="mb-4">
            Wallet Management
        </h1>

        @include('admin.wallets.partials.kpis')

        @include('admin.wallets.partials.wallet-table')

    </div>

@endsection
