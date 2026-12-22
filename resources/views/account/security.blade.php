@extends('layouts.app')
@section('content')
<div class="wallet-page" style="max-width:820px;margin:0 auto;">
    <div class="page-head">
        <div>
            <h1 class="ph-title">Cuenta</h1>
            <p class="ph-sub">Administra tu perfil, seguridad y notificaciones.</p>
        </div>
    </div>

    @include('account._tabs')

    @if (session('status')) <div class="flash-ok">{{ session('status') }}</div> @endif
    @if ($errors->any()) <div class="alert-error"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div> @endif

    <!-- Seguridad -->
    <div class="card">
        <h2 class="section-title" style="margin-top:0;"><i class="fa-solid fa-shield-halved" style="color:#dc2626;margin-right:8px;"></i>Seguridad</h2>
        <p class="muted">Actualiza y confirma tu contraseña.</p>
        <form method="POST" action="{{ route('account.password') }}" style="margin-top:10px;">
            @csrf
            <x-password-field
                name="current_password"
                id="current_password"
                label="Contraseña actual"
                autocomplete="current-password"
            />
            <x-password-field
                name="password"
                id="account_password"
                label="Nueva contraseña"
                autocomplete="new-password"
                :strength="true"
                :checklist="true"
            />
            <x-password-field
                name="password_confirmation"
                id="account_password_confirmation"
                label="Confirmar contraseña"
                autocomplete="new-password"
            />
            <button type="submit" class="btn-primary" style="margin-top:12px;">Actualizar contraseña</button>
        </form>
    </div>
</div>
@endsection
