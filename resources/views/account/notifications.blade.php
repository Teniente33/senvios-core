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
            <p class="muted" style="font-size:12px;">Las notificaciones llegan a: {{ $user->email }} <a href="{{ route('account.index') }}">Editar</a></p>
            <div style="display:flex;gap:8px;margin-top:12px;">
                <button type="submit" class="btn-primary">Guardar</button>
                <a href="{{ route('account.notifications.index') }}" class="btn-light">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
