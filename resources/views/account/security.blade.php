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
            <span class="acct-head-icon"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i></span>
            <div>
                <h2>Seguridad</h2>
                <p>Actualiza y confirma tu contraseña.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('account.password') }}">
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
            <div class="acct-form-actions">
                <button type="submit" class="btn-primary">Actualizar contraseña</button>
            </div>
        </form>
    </div>

    <div class="card" style="margin-top:18px;">
        <div class="acct-head">
            <span class="acct-head-icon"><i class="fa-solid fa-plug" aria-hidden="true"></i></span>
            <div>
                <h2>API de consumo</h2>
                <p>Usa tu API key para consultar el ticket de envío y enviarlo por WhatsApp.</p>
            </div>
        </div>

        @if (session('api_token_plain'))
            <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:12px;padding:12px;margin-bottom:14px;">
                <p style="margin:0 0 8px;font-weight:700;color:#166534;">Copia tu API key ahora. No se volverá a mostrar.</p>
                <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
                    <input type="text" id="apiTokenPlain" readonly value="{{ session('api_token_plain') }}" style="flex:1;min-width:220px;font-family:monospace;padding:9px 10px;border:1px solid #86efac;border-radius:9px;background:#fff;">
                    <button type="button" class="btn-primary" id="apiTokenCopy">Copiar</button>
                </div>
            </div>
        @endif

        <p style="margin:0 0 10px;">
            @if ($user->api_token_last4)
                API key activa: <strong>••••{{ $user->api_token_last4 }}</strong>
                @if ($user->api_token_created_at)
                    <span class="muted">(creada {{ $user->api_token_created_at->format('d/m/Y H:i') }})</span>
                @endif
            @else
                <span class="muted">No tienes una API key activa.</span>
            @endif
        </p>

        <div class="acct-form-actions" style="display:flex;gap:8px;flex-wrap:wrap;">
            <form method="POST" action="{{ route('account.api-token.generate') }}">
                @csrf
                <button type="submit" class="btn-primary">{{ $user->api_token_last4 ? 'Regenerar API key' : 'Generar API key' }}</button>
            </form>
            @if ($user->api_token_last4)
                <form method="POST" action="{{ route('account.api-token.revoke') }}" onsubmit="return confirm('¿Revocar la API key? Las integraciones dejarán de funcionar.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-secondary">Revocar API key</button>
                </form>
            @endif
        </div>

        <div style="margin-top:16px;border-top:1px solid #e2e8f0;padding-top:12px;">
            <p style="margin:0 0 8px;font-weight:700;">Endpoints</p>
            <p class="muted" style="margin:0 0 4px;">Envía la API key en <code>Authorization: Bearer TU_API_KEY</code> o <code>X-API-Key</code>.</p>
            <ul style="margin:6px 0 0;padding-left:18px;font-size:13px;">
                <li><code>GET /api/v1/shipments/{guia}/ticket-envio</code> — datos del ticket de envío y enlace de WhatsApp.</li>
                <li><code>GET /api/v1/shipments/{guia}/ticket-envio/pdf</code> — PDF del ticket de envío (sin datos monetarios).</li>
                <li><code>POST /api/v1/shipments/{guia}/ticket-envio/whatsapp</code> — enlace de WhatsApp (opcional: <code>phone</code>).</li>
            </ul>
        </div>
    </div>
</div>
@include('wallet.partials.styles')
@include('account._styles')
@endsection

@push('scripts')
<script>
(function () {
    var btn = document.getElementById('apiTokenCopy');
    var input = document.getElementById('apiTokenPlain');
    if (!btn || !input) return;
    btn.addEventListener('click', function () {
        input.select();
        var done = function () { btn.textContent = 'Copiada'; setTimeout(function () { btn.textContent = 'Copiar'; }, 1800); };
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(input.value).then(done, function () { document.execCommand('copy'); done(); });
        } else {
            document.execCommand('copy');
            done();
        }
    });
})();
</script>
@endpush
