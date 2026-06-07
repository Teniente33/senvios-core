@extends('layouts.app')

@section('content')

    <h1>

        {{ $client->business_name
            ?: $client->first_name }}

    </h1>

    <div class="quote-box">

        RFC:
        {{ $client->rfc }}

        <br>

        Email:
        {{ $client->email }}

        <br>

        Teléfono:
        {{ $client->phone }}

    </div>

@endsection
