@extends('layouts.app')

@section('content')

    <div class="wallet-page" id="wallet-top">

        <div class="wallet-hero" style="background:linear-gradient(135deg,#7c2d12 0%,#ea580c 55%,#fb923c 100%);">
            <div class="wallet-hero-text">
                <span class="section-kicker">// AVISOS</span>
                <h1 class="page-title">Avisos</h1>
                <p class="muted">Notificaciones y avisos de tu cuenta.</p>
            </div>
        </div>


        <div class="avisos-list">
            <div class="aviso-item aviso-info">
                <i class="fa-solid fa-circle-info"></i>
                <div>
                    <strong>Bienvenido a tu cartera</strong>
                    <p>Recarga saldo para crear tus envíos. Sin suscripciones.</p>
                </div>
            </div>
            <div class="aviso-item aviso-warn">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <div>
                    <strong>Depósitos STP</strong>
                    <p>En quincena los depósitos SPEI pueden tardar más de lo habitual.</p>
                </div>
            </div>
        </div>

    </div>

@endsection

@include('wallet.partials.styles')