@extends('layouts.app')
@section('content')
<div class="wallet-page acct-page" style="max-width:880px;margin:0 auto;">
    <div class="page-head">
        <div>
            <h1 class="ph-title">Cuenta</h1>
            <p class="ph-sub">Administra tu perfil, seguridad y notificaciones.</p>
        </div>
    </div>

    @include('account._tabs')

    @if (session('status')) <div class="flash-ok">{{ session('status') }}</div> @endif
    @if ($errors->any()) <div class="alert-error"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div> @endif

    <div class="card">
        <div class="acct-head">
            <span class="acct-head-icon"><i class="fa-solid fa-bell" aria-hidden="true"></i></span>
            <div>
                <h2>Notificaciones</h2>
                <p>Elige qué avisos quieres recibir. Puedes cambiarlo cuando quieras.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('account.notifications') }}">
            @csrf
            @php $p = $user->notification_preferences ?? []; @endphp
            <div class="acct-prefs">
                <label class="acct-pref" for="acct_link_completed">
                    <input type="checkbox" id="acct_link_completed" name="link_completed" value="1" @checked($p['link_completed'] ?? false) @if($errors->has('link_completed')) aria-invalid="true" aria-describedby="link_completed-error" @endif>
                    <span>
                        <strong>Link de pedido completado</strong>
                        <small>Te avisamos cada vez que un cliente completa uno de tus links.</small>
                    </span>
                </label>
                <label class="acct-pref" for="acct_weekly_summary">
                    <input type="checkbox" id="acct_weekly_summary" name="weekly_summary" value="1" @checked($p['weekly_summary'] ?? false) @if($errors->has('weekly_summary')) aria-invalid="true" aria-describedby="weekly_summary-error" @endif>
                    <span>
                        <strong>Resumen semanal</strong>
                        <small>Cada lunes te recordamos qué órdenes aún no tienen envío.</small>
                    </span>
                </label>
                <label class="acct-pref" for="acct_order_edited">
                    <input type="checkbox" id="acct_order_edited" name="order_edited" value="1" @checked($p['order_edited'] ?? false) @if($errors->has('order_edited')) aria-invalid="true" aria-describedby="order_edited-error" @endif>
                    <span>
                        <strong>Edición de orden</strong>
                        <small>Cuando un cliente actualiza la información de su formulario.</small>
                    </span>
                </label>
                <label class="acct-pref" for="acct_support_reply">
                    <input type="checkbox" id="acct_support_reply" name="support_reply" value="1" @checked($p['support_reply'] ?? false) @if($errors->has('support_reply')) aria-invalid="true" aria-describedby="support_reply-error" @endif>
                    <span>
                        <strong>Respuesta a tu reporte de soporte</strong>
                        <small>Te enviamos un correo cuando nuestro equipo responde uno de tus reportes.</small>
                    </span>
                </label>
            </div>

            <div class="acct-note">
                <span>Las notificaciones llegan a: <strong>{{ $user->email }}</strong></span>
                <a href="{{ route('account.index') }}">Editar</a>
            </div>

            <div class="acct-form-actions" style="margin-top:22px;">
                <a href="{{ route('account.notifications.index') }}" class="btn-light">Cancelar</a>
                <button type="submit" class="btn-primary">Guardar cambios</button>
            </div>
        </form>
    </div>
</div>
@include('wallet.partials.styles')
@include('account._styles')
@endsection
