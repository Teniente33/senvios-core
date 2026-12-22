<style>
    .sp-field { width: 100%; margin-bottom: 16px; }
    .sp-field .sp-control { position: relative; }
    .sp-field .sp-control input.sp-input {
        width: 100% !important;
        height: 58px !important;
        padding: 20px 52px 4px 14px !important;
        border: 1.6px solid #d7dceb !important;
        border-radius: 14px !important;
        background: #fff !important;
        color: #0f172a !important;
        font-family: inherit !important;
        font-size: 15px !important;
        font-weight: 500 !important;
        letter-spacing: .5px;
        outline: none;
        box-shadow: none;
        transition: border-color .18s ease, box-shadow .18s ease;
    }
    .sp-field .sp-control input.sp-input:focus {
        border-color: #2563eb !important;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, .12) !important;
    }
    .sp-field.is-strong .sp-control input.sp-input {
        border-color: #22c55e !important;
        box-shadow: 0 0 0 4px rgba(34, 197, 94, .12) !important;
    }
    .sp-field .sp-control .sp-label {
        position: absolute !important;
        left: 11px !important;
        top: -9px !important;
        margin: 0 !important;
        padding: 0 6px !important;
        background: #fff !important;
        border-radius: 6px;
        display: block !important;
        font-size: 12px !important;
        font-weight: 700 !important;
        letter-spacing: .2px !important;
        text-transform: none !important;
        color: #64748b !important;
        line-height: 1.4 !important;
        pointer-events: none;
        transition: color .18s ease;
    }
    .sp-field .sp-control:focus-within .sp-label { color: #2563eb !important; }
    .sp-field.is-strong .sp-control .sp-label { color: #16a34a !important; }
    .sp-field .sp-eye {
        position: absolute;
        right: 8px;
        top: 50%;
        transform: translateY(-50%);
        width: 38px;
        height: 38px;
        border: none;
        border-radius: 10px;
        background: transparent;
        color: #64748b;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        cursor: pointer;
        padding: 0;
        transition: background-color .15s ease, color .15s ease;
    }
    .sp-field .sp-eye:hover { background: #f1f5f9; color: #2563eb; }
    .sp-field .sp-eye:focus-visible { outline: 2px solid #2563eb; outline-offset: 1px; }
    .sp-meter { margin-top: 10px; }
    .sp-meter-head { display: flex; justify-content: space-between; align-items: center; gap: 10px; font-size: 12.5px; color: #64748b; font-weight: 600; }
    .sp-meter-head strong { font-weight: 700; color: #94a3b8; }
    .sp-meter[data-level="1"] .sp-meter-head strong { color: #ef4444; }
    .sp-meter[data-level="2"] .sp-meter-head strong { color: #f97316; }
    .sp-meter[data-level="3"] .sp-meter-head strong { color: #eab308; }
    .sp-meter[data-level="4"] .sp-meter-head strong { color: #22c55e; }
    .sp-meter[data-level="5"] .sp-meter-head strong { color: #16a34a; }
    .sp-meter-track { margin-top: 7px; height: 7px; border-radius: 999px; background: #e5e7eb; overflow: hidden; }
    .sp-meter-fill { display: block; height: 100%; width: 0; border-radius: inherit; background: #ef4444; transition: width .22s ease, background-color .22s ease; }
    .sp-checks { list-style: none; display: flex; flex-wrap: wrap; gap: 8px 14px; margin: 12px 0 0; padding: 0; }
    .sp-checks li { display: inline-flex; align-items: center; gap: 6px; margin: 0; font-size: 12.5px; font-weight: 600; letter-spacing: 0; text-transform: none; color: #94a3b8; }
    .sp-checks li .sp-dot { width: 16px; height: 16px; border-radius: 50%; background: #e2e8f0; color: transparent; display: inline-flex; align-items: center; justify-content: center; font-size: 8px; flex-shrink: 0; transition: background-color .18s ease, color .18s ease; }
    .sp-checks li.ok { color: #16a34a; }
    .sp-checks li.ok .sp-dot { background: #22c55e; color: #fff; }
    .sp-field .sp-error { margin: 6px 0 0; font-size: 12.5px; font-weight: 600; color: #dc2626; }
</style>

<script>
(function () {
    function initPasswordFields() {
        document.querySelectorAll('[data-sp-input]').forEach(function (input) {
            if (input.dataset.spReady === '1') return;
            input.dataset.spReady = '1';
            var field = input.closest('.sp-field');
            if (!field) return;

            var eye = field.querySelector('[data-sp-eye]');
            if (eye) {
                eye.addEventListener('click', function () {
                    var show = input.type === 'password';
                    input.type = show ? 'text' : 'password';
                    eye.setAttribute('aria-pressed', show ? 'true' : 'false');
                    eye.setAttribute('aria-label', show ? 'Ocultar contraseña' : 'Mostrar contraseña');
                    var icon = eye.querySelector('i');
                    if (icon) icon.className = show ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye';
                    input.focus();
                });
            }

            var meter = field.querySelector('[data-sp-meter]');
            if (!meter) return;
            var fill = meter.querySelector('[data-sp-meter-fill]');
            var label = meter.querySelector('[data-sp-meter-label]');
            var checks = field.querySelectorAll('.sp-checks li');

            function evaluate() {
                var v = input.value || '';
                var tests = {
                    length: v.length >= 8,
                    upper: /[A-Z]/.test(v),
                    lower: /[a-z]/.test(v),
                    number: /[0-9]/.test(v),
                    symbol: /[^A-Za-z0-9]/.test(v)
                };
                var score = 0;
                checks.forEach(function (li) {
                    var ok = !!tests[li.getAttribute('data-check')];
                    li.classList.toggle('ok', ok);
                    if (ok) score++;
                });
                if (!checks.length) {
                    score = Object.keys(tests).filter(function (k) { return tests[k]; }).length;
                }
                if (!v.length) score = 0;
                var labels = ['Escribe una contraseña', 'Muy débil', 'Débil', 'Media', 'Fuerte', 'Muy fuerte'];
                var colors = ['#e5e7eb', '#ef4444', '#f97316', '#eab308', '#22c55e', '#16a34a'];
                meter.setAttribute('data-level', String(score));
                if (fill) {
                    fill.style.width = (score / 5 * 100) + '%';
                    fill.style.backgroundColor = colors[score];
                }
                if (label) label.textContent = v.length ? labels[score] : labels[0];
                field.classList.toggle('is-strong', score >= 4);
            }
            input.addEventListener('input', evaluate);
            evaluate();
        });
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initPasswordFields);
    } else {
        initPasswordFields();
    }
})();
</script>
