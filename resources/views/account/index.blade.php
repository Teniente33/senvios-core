@extends('layouts.app')
@section('content')
<div class="wallet-page" style="max-width:820px;margin:0 auto;">
    <div class="page-head">
        <div>
            <h1 class="ph-title">Cuenta</h1>
            <p class="ph-sub">Administra tu perfil, seguridad y notificaciones.</p>
        </div>
    </div>

    @if (session('status')) <div class="flash-ok">{{ session('status') }}</div> @endif
    @if ($errors->any()) <div class="alert-error"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div> @endif

    <!-- Perfil -->
    <div class="card" style="margin-bottom:16px;">
        <h2 class="section-title" style="margin-top:0;"><i class="fa-solid fa-user" style="color:#2563eb;margin-right:8px;"></i>Datos de perfil</h2>
        <form method="POST" action="{{ route('account.profile') }}">
            @csrf
            <label>Nombre</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required @if($errors->has('name')) aria-invalid="true" aria-describedby="name-error" @endif>
            <label style="margin-top:10px;display:block;">Empresa</label>
            <input type="text" name="company" value="{{ old('company', $user->company) }}" @if($errors->has('company')) aria-invalid="true" aria-describedby="company-error" @endif>
            <label style="margin-top:10px;display:block;">Correo electrónico</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required @if($errors->has('email')) aria-invalid="true" aria-describedby="email-error" @endif>
            <label style="margin-top:10px;display:block;">Teléfono</label>
            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" @if($errors->has('phone')) aria-invalid="true" aria-describedby="phone-error" @endif>
            <button type="submit" class="btn-primary" style="margin-top:12px;">Guardar</button>
        </form>
    </div>

    <!-- Seguridad -->
    <div class="card" style="margin-bottom:16px;">
        <h2 class="section-title" style="margin-top:0;"><i class="fa-solid fa-shield-halved" style="color:#dc2626;margin-right:8px;"></i>Seguridad</h2>
        <p class="muted">Actualiza y confirma tu contraseña.</p>
        <form method="POST" action="{{ route('account.password') }}">
            @csrf
            <label>Contraseña actual</label>
            <input type="password" name="current_password" required @if($errors->has('current_password')) aria-invalid="true" aria-describedby="current_password-error" @endif>
            <label style="margin-top:10px;display:block;">Nueva contraseña</label>
            <input type="password" name="password" required @if($errors->has('password')) aria-invalid="true" aria-describedby="password-error" @endif>
            <label style="margin-top:10px;display:block;">Confirmar contraseña</label>
            <input type="password" name="password_confirmation" required @if($errors->has('password_confirmation')) aria-invalid="true" aria-describedby="password_confirmation-error" @endif>
            <button type="submit" class="btn-primary" style="margin-top:12px;">Actualizar contraseña</button>
        </form>
    </div>

    <!-- Mis direcciones -->
    <div class="card" id="mis-direcciones" style="margin-bottom:16px;">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;">
            <h2 class="section-title" style="margin:0;"><i class="fa-solid fa-location-dot" style="color:#7c3aed;margin-right:8px;"></i>Mis direcciones</h2>
            <a href="{{ route('shipments.create') }}" class="btn-light">Agregar dirección</a>
        </div>
        <p class="muted" style="margin:6px 0 0;">Aquí se guardan las direcciones que creas al hacer un envío.</p>
        @if ($addresses->isEmpty())
            <p class="muted" style="margin:12px 0 0;">Aún no tienes direcciones guardadas.</p>
        @else
            <div style="display:flex;flex-direction:column;gap:10px;margin-top:12px;">
                @foreach ($addresses as $addr)
                    <div style="border:1px solid #e2e8f0;border-radius:12px;padding:12px 14px;display:flex;justify-content:space-between;gap:12px;align-items:flex-start;">
                        <div style="min-width:0;">
                            <strong>{{ $addr->name ?: 'Dirección' }}</strong>
                            <span style="display:inline-block;margin-left:6px;padding:2px 8px;border-radius:999px;font-size:10.5px;font-weight:700;background:#eef2ff;color:#4338ca;">{{ $addr->type === 'sender' ? 'Remitente' : 'Destinatario' }}</span>
                            <div style="font-size:13px;color:#475569;margin-top:3px;">{{ $addr->address }} {{ $addr->interior ? 'Int. '.$addr->interior : '' }}</div>
                            <div style="font-size:12.5px;color:#64748b;">{{ collect([$addr->colony, $addr->city, $addr->state, $addr->postal_code])->filter()->implode(', ') }}@if ($addr->phone) · {{ $addr->phone }}@endif</div>
                        </div>
                        <form method="POST" action="{{ route('account.addresses.destroy', $addr) }}" onsubmit="return confirm('¿Eliminar esta dirección?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-light" style="color:#dc2626;">Eliminar</button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Notificaciones -->
    <div class="card">
        <h2 class="section-title" style="margin-top:0;"><i class="fa-solid fa-bell" style="color:#d97706;margin-right:8px;"></i>Notificaciones</h2>
        <p class="muted">Elige qué avisos quieres recibir. Puedes cambiarlo cuando quieras.</p>
        <form method="POST" action="{{ route('account.notifications') }}">
            @csrf
            @php $p = $user->notification_preferences ?? []; @endphp
            <div style="margin-top:10px;">
                <label><input type="checkbox" name="link_completed" value="1" @checked($p['link_completed'] ?? false) @if($errors->has('link_completed')) aria-invalid="true" aria-describedby="link_completed-error" @endif> Link de pedido completado</label>
                <p class="muted" style="margin:4px 0 12px 24px;font-size:12px;">Te avisamos cada vez que un cliente completa uno de tus links.</p>
                <label><input type="checkbox" name="weekly_summary" value="1" @checked($p['weekly_summary'] ?? false) @if($errors->has('weekly_summary')) aria-invalid="true" aria-describedby="weekly_summary-error" @endif> Resumen semanal</label>
                <p class="muted" style="margin:4px 0 12px 24px;font-size:12px;">Cada lunes te recordamos qué órdenes aún no tienen envío.</p>
                <label><input type="checkbox" name="order_edited" value="1" @checked($p['order_edited'] ?? false) @if($errors->has('order_edited')) aria-invalid="true" aria-describedby="order_edited-error" @endif> Edición de orden</label>
                <p class="muted" style="margin:4px 0 12px 24px;font-size:12px;">Cuando un cliente actualiza la información de su formulario.</p>
                <label><input type="checkbox" name="support_reply" value="1" @checked($p['support_reply'] ?? false) @if($errors->has('support_reply')) aria-invalid="true" aria-describedby="support_reply-error" @endif> Reportes de soporte — Respuesta en tu reporte</label>
                <p class="muted" style="margin:4px 0 12px 24px;font-size:12px;">Te enviamos un correo cuando nuestro equipo responde uno de tus reportes.</p>
            </div>
            <p class="muted" style="font-size:12px;">Las notificaciones llegan a: {{ $user->email }} <a href="#">Editar</a></p>
            <div style="display:flex;gap:8px;margin-top:12px;">
                <button type="submit" class="btn-primary">Guardar</button>
                <a href="{{ route('account.index') }}" class="btn-light">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@include('wallet.partials.styles')
@endsection