@extends('layouts.app')

@section('content')
    <div class="container-fluid">

        <h1 class="mb-4">Wallets de la Plataforma</h1>

        @include('admin.finance.partials.wallets-table')

    </div>
@endsection
