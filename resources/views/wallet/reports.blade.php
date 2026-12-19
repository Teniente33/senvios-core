@extends('layouts.app')

@section('content')

    <div class="wallet-page" id="wallet-top">

        <div class="wallet-hero">
            <div class="wallet-hero-text">
                <span class="section-kicker">// REPORTES</span>
                <h1 class="page-title">Reportes</h1>
                <p class="muted">Descarga reportes de tus envíos, recargas y movimientos.</p>
            </div>
        </div>

        @include('wallet.partials.tabs')

        <div class="reports-grid">
            <a href="{{ route('wallet.reports.shipments') }}" class="report-card">
                <i class="fa-solid fa-truck-fast"></i>
                <strong>Envíos</strong>
                <small>Historial de guías y costos (CSV)</small>
            </a>
            <a href="{{ route('wallet.reports.recharges') }}" class="report-card">
                <i class="fa-solid fa-wallet"></i>
                <strong>Recargas</strong>
                <small>Órdenes y métodos de pago (CSV)</small>
            </a>
            <a href="{{ route('wallet.reports.transactions') }}" class="report-card">
                <i class="fa-solid fa-list"></i>
                <strong>Movimientos</strong>
                <small>Abonos y cargos de saldo (CSV)</small>
            </a>
            <a href="{{ route('wallet.reports.extra-charges') }}" class="report-card">
                <i class="fa-solid fa-receipt"></i>
                <strong>Cargos extras</strong>
                <small>Seguros y servicios adicionales (CSV)</small>
            </a>
        </div>

    </div>

@endsection

@include('wallet.partials.styles')