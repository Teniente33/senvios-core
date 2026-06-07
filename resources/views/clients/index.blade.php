@extends('layouts.app')

@section('content')

    <div class="section-kicker">
        CLIENTES
    </div>

    <h1 class="page-title">
        Clientes
    </h1>

    @include('clients.partials.kpis')

    @include('clients.partials.filters')

    <div class="mb-4">

        <a
            href="{{ route('clients.create') }}"
            class="btn btn-primary">

            Nuevo Cliente

        </a>

    </div>

    @foreach($clients as $client)

        @include(
            'clients.partials.card',
            compact('client')
        )

    @endforeach

@endsection
