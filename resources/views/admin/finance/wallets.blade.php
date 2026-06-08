@extends('layouts.app')

@section('content')

    <div class="container-fluid">

        <h1>
            Wallets
        </h1>

        @include(
            'admin.finance.partials.wallets-table'
        )

    </div>

@endsection
