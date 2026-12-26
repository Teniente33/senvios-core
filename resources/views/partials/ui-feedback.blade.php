{{-- Senvios · Feedback global: skeleton loaders, toasts, errores, estado offline y navegación --}}
@once
<style>
    /* ── Skeleton loaders ─────────────────────────────────── */
    :root {
        --sv-skel-base: #e8edf8;
        --sv-skel-hi: #f6f8ff;
    }
    .sv-skel {
        display: block;
        background: linear-gradient(90deg, var(--sv-skel-base) 25%, var(--sv-skel-hi) 50%, var(--sv-skel-base) 75%);
        background-size: 200% 100%;
        animation: svShimmer 1.3s ease-in-out infinite;
        border-radius: 8px;
    }
    @keyframes svShimmer {
        0% { background-position: 200% 0; }
        100% { background-position: -200% 0; }
    }
    .sv-skel-line { height: 12px; margin-bottom: 8px; }
    .sv-skel-line.lg { height: 18px; }
    .sv-skel-line.sm { height: 10px; }
    .sv-skel-line:last-child { margin-bottom: 0; }
    .sv-skel-w40 { width: 40%; }
    .sv-skel-w60 { width: 60%; }
    .sv-skel-w80 { width: 80%; }
    .sv-skel-w100 { width: 100%; }
    .sv-skel-card {
        background: #fff;
        border: 1px solid #e6e9f2;
        border-radius: 16px;
        padding: 18px;
        box-shadow: 0 1px 2px rgba(15, 23, 42, .04), 0 8px 24px rgba(15, 23, 42, .04);
        margin-bottom: 14px;
    }
    .sv-skel-row {
        display: grid;
        grid-template-columns: 56px 1.4fr 1fr 90px;
        gap: 14px;
        align-items: center;
    }
    .sv-skel-row + .sv-skel-row { margin-top: 16px; }
    .sv-skel-thumb { width: 56px; height: 56px; border-radius: 12px; }
    .sv-skel-pill { height: 28px; border-radius: 999px; }
    @media (max-width: 640px) {
        .sv-skel-row { grid-template-columns: 44px 1fr; }
        .sv-skel-row > :nth-child(n+3) { display: none; }
        .sv-skel-thumb { width: 44px; height: 44px; }
    }
    @media (prefers-reduced-motion: reduce) {
        .sv-skel { animation: none; }
    }

    /* ── Barra de progreso y skeleton de navegación ──────── */
    .sv-progress {
        position: fixed;
        top: 0;
        left: 0;
        height: 3px;
        width: 0;
        background: linear-gradient(90deg, #2563eb, #7c3aed, #ec4899);
        z-index: 9999;
        opacity: 0;
        pointer-events: none;
        transition: width .25s ease, opacity .2s ease;
    }
    .sv-progress.show { opacity: 1; width: 78%; }

    .sv-nav-skeleton {
        position: fixed;
        inset: 0;
        z-index: 90;
        display: none;
        background: #f8fafc;
        padding: 26px 32px 40px calc(var(--sidebar-w, 248px) + 32px);
        overflow: hidden;
    }
    .sv-nav-skeleton.show { display: block; }
    body.sidebar-collapsed .sv-nav-skeleton { padding-left: calc(var(--sidebar-rail, 84px) + 32px); }
    .sv-nav-skeleton .sv-skel-head {
        height: 96px;
        border-radius: 22px;
        margin-bottom: 18px;
        background: linear-gradient(115deg, #dbe7ff 0%, #e8e4ff 55%, #fde7f2 100%);
        animation: none;
    }
    @media (max-width: 992px) {
        .sv-nav-skeleton { padding: 18px 16px 32px; }
    }

    /* ── Toasts ──────────────────────────────────────────── */
    .sv-toast-stack {
        position: fixed;
        right: 24px;
        bottom: 24px;
        z-index: 9998;
        display: flex;
        flex-direction: column;
        gap: 10px;
        width: min(380px, calc(100vw - 32px));
    }
    .sv-toast {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        background: #0f172a;
        color: #fff;
        padding: 12px 16px;
        border-radius: 12px;
        font-size: 13.5px;
        font-weight: 600;
        line-height: 1.4;
        box-shadow: 0 14px 34px rgba(15, 23, 42, .28);
        animation: svToastIn .2s ease both;
    }
    .sv-toast.success { background: #065f46; }
    .sv-toast.error { background: #9f1239; }
    .sv-toast.info { background: #1e1b4b; }
    .sv-toast i { margin-top: 2px; }
    .sv-toast button {
        margin-left: auto;
        background: transparent;
        border: none;
        color: inherit;
        opacity: .75;
        cursor: pointer;
        font-size: 18px;
        line-height: 1;
        padding: 0;
    }
    @keyframes svToastIn {
        from { opacity: 0; transform: translateY(12px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @media (max-width: 640px) {
        .sv-toast-stack { right: 12px; bottom: 84px; left: 12px; width: auto; }
    }

    /* ── Aviso sin conexión ──────────────────────────────── */
    .sv-offline {
        position: fixed;
        top: 10px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 9999;
        background: #92400e;
        color: #fff;
        padding: 8px 16px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 700;
        box-shadow: 0 8px 20px rgba(15, 23, 42, .25);
        white-space: nowrap;
        max-width: calc(100vw - 24px);
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .sv-offline[hidden] { display: none; }
</style>
@endonce

<div id="svProgress" class="sv-progress" aria-hidden="true"></div>

<div id="svNavSkeleton" class="sv-nav-skeleton" aria-hidden="true">
    <div class="sv-skel sv-skel-head"></div>
    <div class="sv-skel-card">
        <div class="sv-skel sv-skel-line lg sv-skel-w40"></div>
        <div class="sv-skel sv-skel-line sv-skel-w80"></div>
        <div class="sv-skel sv-skel-line sm sv-skel-w60"></div>
    </div>
    <div class="sv-skel-card">
        <div class="sv-skel-row">
            <span class="sv-skel sv-skel-thumb"></span>
            <div>
                <div class="sv-skel sv-skel-line lg sv-skel-w60"></div>
                <div class="sv-skel sv-skel-line sv-skel-w80"></div>
            </div>
            <div>
                <div class="sv-skel sv-skel-line sv-skel-w60"></div>
                <div class="sv-skel sv-skel-line sm sv-skel-w40"></div>
            </div>
            <span class="sv-skel sv-skel-pill"></span>
        </div>
        <div class="sv-skel-row">
            <span class="sv-skel sv-skel-thumb"></span>
            <div>
                <div class="sv-skel sv-skel-line lg sv-skel-w60"></div>
                <div class="sv-skel sv-skel-line sv-skel-w80"></div>
            </div>
            <div>
                <div class="sv-skel sv-skel-line sv-skel-w60"></div>
                <div class="sv-skel sv-skel-line sm sv-skel-w40"></div>
            </div>
            <span class="sv-skel sv-skel-pill"></span>
        </div>
        <div class="sv-skel-row">
            <span class="sv-skel sv-skel-thumb"></span>
            <div>
                <div class="sv-skel sv-skel-line lg sv-skel-w60"></div>
                <div class="sv-skel sv-skel-line sv-skel-w80"></div>
            </div>
            <div>
                <div class="sv-skel sv-skel-line sv-skel-w60"></div>
                <div class="sv-skel sv-skel-line sm sv-skel-w40"></div>
            </div>
            <span class="sv-skel sv-skel-pill"></span>
        </div>
    </div>
    <div class="sv-skel-card">
        <div class="sv-skel sv-skel-line sv-skel-w40"></div>
        <div class="sv-skel sv-skel-line sv-skel-w60"></div>
        <div class="sv-skel sv-skel-line sm sv-skel-w80"></div>
    </div>
</div>

<div id="svOffline" class="sv-offline" role="status" hidden>Sin conexión a internet</div>

<div id="svToastStack" class="sv-toast-stack" aria-live="polite" aria-atomic="false"></div>

<script>
(function () {
    'use strict';

    if (window.SenviosUI) return;

    var toastStack = document.getElementById('svToastStack');
    var progress = document.getElementById('svProgress');
    var navSkeleton = document.getElementById('svNavSkeleton');
    var offlineBanner = document.getElementById('svOffline');
    var navTimer = null;
    var navActive = false;

    function escapeHtml(value) {
        return String(value == null ? '' : value).replace(/[&<>"']/g, function (c) {
            return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c];
        });
    }

    function toast(message, type, timeout) {
        if (!message || !toastStack) return;
        type = type || 'info';
        var el = document.createElement('div');
        el.className = 'sv-toast ' + type;
        el.setAttribute('role', type === 'error' ? 'alert' : 'status');
        var icon = type === 'error' ? 'fa-triangle-exclamation' : (type === 'success' ? 'fa-circle-check' : 'fa-circle-info');
        el.innerHTML = '<i class="fa-solid ' + icon + '" aria-hidden="true"></i><span>' + escapeHtml(message) + '</span>' +
            '<button type="button" aria-label="Cerrar aviso">&times;</button>';
        var close = function () { if (el.parentNode) el.parentNode.removeChild(el); };
        el.querySelector('button').addEventListener('click', close);
        toastStack.appendChild(el);
        setTimeout(close, timeout || (type === 'error' ? 6500 : 4000));
    }

    function skeletonMarkup(type, count) {
        var n = Math.max(1, parseInt(count, 10) || 3);
        var html = '';
        if (type === 'quote' || type === 'options') {
            for (var i = 0; i < n; i++) {
                html += '<div class="sv-skel-card" style="margin-bottom:10px">' +
                    '<div class="sv-skel-row">' +
                    '<span class="sv-skel sv-skel-thumb"></span>' +
                    '<div><div class="sv-skel sv-skel-line lg sv-skel-w60"></div><div class="sv-skel sv-skel-line sv-skel-w80"></div></div>' +
                    '<div><div class="sv-skel sv-skel-line sv-skel-w60"></div><div class="sv-skel sv-skel-line sm sv-skel-w40"></div></div>' +
                    '<span class="sv-skel sv-skel-pill"></span>' +
                    '</div></div>';
            }
            return html;
        }
        if (type === 'tracking') {
            return '<div class="sv-skel-card" style="margin-top:20px">' +
                '<div class="sv-skel sv-skel-line lg sv-skel-w40"></div>' +
                '<div class="sv-skel sv-skel-line sv-skel-w60"></div>' +
                '<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:12px;margin:18px 0">' +
                '<div class="sv-skel" style="height:62px;border-radius:12px"></div>' +
                '<div class="sv-skel" style="height:62px;border-radius:12px"></div>' +
                '<div class="sv-skel" style="height:62px;border-radius:12px"></div>' +
                '</div>' +
                '<div class="sv-skel sv-skel-line sv-skel-w100"></div>' +
                '<div class="sv-skel sv-skel-line sv-skel-w80"></div>' +
                '<div class="sv-skel sv-skel-line sv-skel-w60"></div>' +
                '</div>';
        }
        if (type === 'cards') {
            for (var j = 0; j < n; j++) {
                html += '<div class="sv-skel-card"><div class="sv-skel sv-skel-line lg sv-skel-w40"></div>' +
                    '<div class="sv-skel sv-skel-line sv-skel-w100"></div>' +
                    '<div class="sv-skel sv-skel-line sv-skel-w80"></div></div>';
            }
            return html;
        }
        // list / lines
        for (var k = 0; k < n; k++) {
            html += '<div class="sv-skel sv-skel-line sv-skel-w100"></div>' +
                '<div class="sv-skel sv-skel-line sv-skel-w60"></div>';
        }
        return html;
    }

    function skeleton(container, type, count) {
        if (!container) return;
        container.innerHTML = skeletonMarkup(type, count);
        container.setAttribute('aria-busy', 'true');
    }

    function clearSkeleton(container) {
        if (!container) return;
        container.removeAttribute('aria-busy');
    }

    function startProgress() {
        if (!progress) return;
        progress.classList.add('show');
        progress.style.width = '15%';
        setTimeout(function () { if (progress.classList.contains('show')) progress.style.width = '72%'; }, 120);
    }

    function stopProgress() {
        if (!progress) return;
        progress.style.width = '100%';
        setTimeout(function () {
            progress.classList.remove('show');
            progress.style.width = '0';
        }, 220);
    }

    function beginNavigation() {
        navActive = true;
        startProgress();
        clearTimeout(navTimer);
        navTimer = setTimeout(function () {
            if (navActive && navSkeleton) navSkeleton.classList.add('show');
        }, 160);
    }

    function endNavigation() {
        navActive = false;
        clearTimeout(navTimer);
        if (navSkeleton) navSkeleton.classList.remove('show');
        stopProgress();
    }

    // Skeletons al navegar entre páginas y al enviar formularios normales.
    document.addEventListener('click', function (e) {
        if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
        var link = e.target && e.target.closest ? e.target.closest('a[href]') : null;
        if (!link) return;
        if (link.target && link.target !== '_self') return;
        if (link.hasAttribute('download') || link.dataset.noSkeleton !== undefined) return;
        if (link.getAttribute('aria-disabled') === 'true') return;
        var href = link.getAttribute('href') || '';
        if (!href || href.charAt(0) === '#') return;
        if (/^(javascript:|mailto:|tel:|blob:|data:)/i.test(href)) return;
        if (link.origin !== window.location.origin) return;
        if (link.pathname === window.location.pathname && link.search === window.location.search && link.hash) return;
        beginNavigation();
    });

    document.addEventListener('submit', function (e) {
        if (e.defaultPrevented) return;
        var form = e.target;
        if (!form || form.tagName !== 'FORM') return;
        if (form.target === '_blank' || form.dataset.noSkeleton !== undefined) return;
        if (form.hasAttribute('data-ajax') || form.enctype === 'multipart/form-data') return;
        beginNavigation();
    });

    window.addEventListener('pageshow', function () { endNavigation(); });
    window.addEventListener('beforeunload', function () { if (navActive) startProgress(); });

    // Estado offline / online.
    function updateOnline() {
        var offline = navigator.onLine === false;
        if (offlineBanner) offlineBanner.hidden = !offline;
        if (offline) toast('Estás sin conexión. Algunas funciones pueden fallar.', 'error');
    }
    window.addEventListener('offline', function () {
        if (offlineBanner) offlineBanner.hidden = false;
        toast('Estás sin conexión. Algunas funciones pueden fallar.', 'error');
    });
    window.addEventListener('online', function () {
        if (offlineBanner) offlineBanner.hidden = true;
        toast('Conexión restablecida.', 'success');
    });
    updateOnline();

    // Errores no controlados: aviso visible y registro en consola.
    var lastGlobalError = 0;
    function reportUnexpected(detail) {
        var now = Date.now();
        if (now - lastGlobalError < 4000) return;
        lastGlobalError = now;
        toast('Ocurrió un error inesperado. Recarga la página si continúa.', 'error');
        if (detail) console.error('[Senvios]', detail);
    }
    window.addEventListener('error', function (event) {
        if (event && event.target && event.target !== window && event.target.tagName) {
            // Errores de carga de recursos (imágenes, scripts externos): no molestar al usuario.
            return;
        }
        reportUnexpected(event.error || event.message);
    }, true);
    window.addEventListener('unhandledrejection', function (event) {
        reportUnexpected(event.reason);
    });

    // Respuestas de error legibles para fetch.
    function messageFromPayload(payload) {
        if (!payload) return '';
        if (typeof payload === 'string') return payload;
        if (payload.errors && typeof payload.errors === 'object') {
            var keys = Object.keys(payload.errors);
            if (keys.length && Array.isArray(payload.errors[keys[0]]) && payload.errors[keys[0]].length) {
                return String(payload.errors[keys[0]][0]);
            }
        }
        if (payload.message) return String(payload.message);
        if (payload.error) return String(payload.error);
        return '';
    }

    function statusMessage(status, payload) {
        var detail = messageFromPayload(payload);
        if (status === 401) return 'Tu sesión expiró. Inicia sesión de nuevo.';
        if (status === 403) return detail || 'No tienes permiso para realizar esta acción.';
        if (status === 404) return detail || 'No se encontró la información solicitada.';
        if (status === 419) return 'Tu sesión expiró. Recarga la página e intenta de nuevo.';
        if (status === 429) return 'Demasiadas solicitudes. Espera un momento e intenta de nuevo.';
        if (status >= 500) return 'El servidor tuvo un problema. Intenta de nuevo en unos minutos.';
        return detail || ('No se pudo completar la solicitud (HTTP ' + status + ').');
    }

    function senviosFetch(url, options) {
        var opts = Object.assign({ credentials: 'same-origin' }, options || {});
        var headers = new Headers(opts.headers || {});
        if (!headers.has('Accept')) headers.set('Accept', 'application/json');
        if (!headers.has('X-Requested-With')) headers.set('X-Requested-With', 'XMLHttpRequest');
        opts.headers = headers;

        return fetch(url, opts).catch(function () {
            var networkError = new Error('No se pudo conectar con el servidor. Revisa tu conexión e intenta de nuevo.');
            networkError.network = true;
            throw networkError;
        }).then(function (res) {
            if (res.ok) return res;
            return res.clone().text().then(function (text) {
                var payload = null;
                try { payload = text ? JSON.parse(text) : null; } catch (e) { payload = null; }
                var err = new Error(statusMessage(res.status, payload));
                err.status = res.status;
                err.payload = payload;
                throw err;
            });
        });
    }

    // Estado local reutilizable (localStorage con respaldo en memoria).
    var stateFallback = {};
    function saveState(key, value) {
        try {
            var raw = JSON.stringify(value);
            localStorage.setItem(key, raw);
            stateFallback[key] = raw;
            return true;
        } catch (e) {
            try { stateFallback[key] = JSON.stringify(value); } catch (e2) {}
            return false;
        }
    }
    function loadState(key) {
        try {
            var raw = localStorage.getItem(key);
            if (raw === null && Object.prototype.hasOwnProperty.call(stateFallback, key)) raw = stateFallback[key];
            return raw ? JSON.parse(raw) : null;
        } catch (e) {
            try { return stateFallback[key] ? JSON.parse(stateFallback[key]) : null; } catch (e2) { return null; }
        }
    }
    function clearState(key) {
        try { localStorage.removeItem(key); } catch (e) {}
        delete stateFallback[key];
    }

    window.SenviosUI = {
        toast: toast,
        skeleton: skeleton,
        clearSkeleton: clearSkeleton,
        startProgress: startProgress,
        stopProgress: stopProgress,
        saveState: saveState,
        loadState: loadState,
        clearState: clearState
    };
    window.senviosFetch = senviosFetch;
})();
</script>
