@extends('layouts.app')

@section('content')

    <div class="wallet-page" id="wallet-top">

        <div class="wallet-hero">
            <div class="wallet-hero-text">
                <span class="section-kicker">// CARGOS EXTRAS</span>
                <h1 class="page-title">Cargos extras</h1>
                <p class="muted">Cargos adicionales a tus envíos: seguro, empaque, recolección especial, etc.</p>
            </div>
        </div>


        @if (session('status'))
            <div class="flash-ok">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert-error">
                <strong>Revisa los datos:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <p class="muted" style="margin:0 0 12px;">Los cargos extra se registran desde el panel de administración (sobrepeso, cambio de dirección, ajustes operativos). Aquí solo consultas el historial.</p>

        <div class="table-card">
            <table class="wallet-table">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Tipo</th>
                        <th>Guía</th>
                        <th>Monto</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($extraCharges as $charge)
                        <tr>
                            <td>{{ $charge->created_at?->format('d/m/Y H:i') }}</td>
                            <td>{{ $charge->concept }}</td>
                            <td>{{ $charge->shipment?->tracking_number ?? '—' }}</td>
                            <td>${{ number_format((float) $charge->amount, 2) }}</td>
                            <td><span class="pill {{ $charge->status }}">{{ $charge->status }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="muted pad">Aún no tienes cargos extras registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

@endsection

@include('wallet.partials.styles')