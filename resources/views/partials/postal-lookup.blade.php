@once
@push('styles')
<style>
    .cp-status { display: flex; align-items: center; gap: 6px; min-height: 18px; margin-top: 6px; font-size: 11.5px; font-weight: 600; color: #64748b; line-height: 1.3; }
    .cp-status.ok { color: #6d28d9; }
    .cp-status.error { color: #be123c; }
    .cp-status.loading { color: #64748b; }
    .cp-status .cp-spin { display: none; width: 11px; height: 11px; border: 2px solid #e2e8f0; border-top-color: #6d28d9; border-radius: 50%; animation: cpSpin .6s linear infinite; flex-shrink: 0; }
    .cp-status.loading .cp-spin { display: inline-block; }
    @keyframes cpSpin { to { transform: rotate(360deg); } }
    .cp-colonies { display: flex; flex-wrap: wrap; gap: 4px; margin-top: 5px; }
    .cp-colony { background: #eef2ff; color: #3730a3; border: 1px solid transparent; font-size: 10.5px; padding: 3px 8px; border-radius: 999px; font-weight: 600; cursor: pointer; font-family: inherit; max-width: 100%; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .cp-colony:hover, .cp-colony.active { background: #6d28d9; color: #fff; }
</style>
@endpush
@push('scripts')
<script>
'use strict';

window.initSenviosPostalLookup = function (prefix, endpoint) {
    const cpInput = document.getElementById(prefix + '_postal_code');
    const countrySelect = document.getElementById(prefix + '_country');
    if (!cpInput || !countrySelect || !endpoint) return;

    let timer = null;
    let requestId = 0;

    function resetUi() {
        const status = document.getElementById(prefix + '_cp_status');
        const message = document.getElementById(prefix + '_cp_message');
        const colonies = document.getElementById(prefix + '_cp_colonies');
        if (status) status.className = 'cp-status idle';
        if (message) message.textContent = '';
        if (colonies) colonies.innerHTML = '';
    }

    function setStatus(state, text) {
        const status = document.getElementById(prefix + '_cp_status');
        const message = document.getElementById(prefix + '_cp_message');
        if (!status || !message) return;
        status.className = 'cp-status ' + state;
        message.textContent = text || '';
    }

    function setValue(id, value) {
        const el = document.getElementById(id);
        if (el) el.value = value ?? '';
    }

    function renderColonies(colonies) {
        const wrap = document.getElementById(prefix + '_cp_colonies');
        const colonyInput = document.getElementById(prefix + '_colony');
        if (!wrap) return;
        wrap.innerHTML = '';
        if (!colonies || !colonies.length) return;

        colonies.forEach(function (name) {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'cp-colony';
            btn.title = name;
            btn.textContent = name;
            if (colonyInput && colonyInput.value === name) btn.classList.add('active');
            btn.addEventListener('click', function () {
                if (colonyInput) colonyInput.value = name;
                wrap.querySelectorAll('.cp-colony').forEach(function (c) { c.classList.toggle('active', c === btn); });
            });
            wrap.appendChild(btn);
        });
    }

    async function lookup() {
        const cp = cpInput.value.replace(/\s+/g, '');
        const country = (countrySelect.value || 'MX').toUpperCase();

        if (!cp) {
            resetUi();
            return;
        }

        if (country === 'MX' && cp.length !== 5) {
            setStatus('idle', 'Ingresa los 5 dígitos del código postal.');
            renderColonies([]);
            return;
        }

        if (country !== 'MX' && cp.length < 3) {
            setStatus('idle', 'Ingresa el código postal completo.');
            renderColonies([]);
            return;
        }

        const currentId = ++requestId;
        setStatus('loading', 'Buscando colonias, ciudad y estado…');
        renderColonies([]);

        try {
            const res = await (window.senviosFetch || fetch)(endpoint + '?cp=' + encodeURIComponent(cp) + '&country=' + encodeURIComponent(country), {
                headers: { Accept: 'application/json' }
            });
            const payload = await res.json().catch(function () { return {}; });

            if (currentId !== requestId) return;

            if (!payload.success || !payload.data) {
                setStatus('error', payload.message || 'Código postal no encontrado. Puedes escribir la colonia, ciudad y estado manualmente.');
                return;
            }

            const data = payload.data;
            setValue(prefix + '_city', data.city || data.municipality || '');
            setValue(prefix + '_state', data.state || '');

            const colonyInput = document.getElementById(prefix + '_colony');
            const colonies = data.colonies || [];
            if (colonyInput && !colonyInput.value && colonies.length === 1) {
                colonyInput.value = colonies[0];
            }

            renderColonies(colonies);
            setStatus('ok', '✓ ' + cp + ' · ' + [data.city, data.state, data.country].filter(Boolean).join(', '));
        } catch (err) {
            if (currentId !== requestId) return;
            const msg = (err && err.message) ? err.message : 'No se pudo consultar el código postal. Puedes escribir los datos manualmente.';
            setStatus('error', msg + ' Puedes escribir los datos manualmente.');
        }
    }

    cpInput.addEventListener('input', function () {
        clearTimeout(timer);
        timer = setTimeout(lookup, 350);
    });
    countrySelect.addEventListener('change', function () {
        if (cpInput.value.trim()) lookup();
    });
}
</script>
@endpush
@endonce
