@push('scripts')
    <script>
        'use strict';
        const INTEGRATION_STORE_URL = @json(route('wallet.integrations.store'));
        let currentIntegrationStore = null;
        const integrationFieldsMap = {
            shopify: ['Tienda (URL)', 'Token de acceso (Admin API)'],
            woocommerce: ['URL del sitio', 'Consumer key', 'Consumer secret'],
            tiendatube: ['ID de tienda', 'API key'],
            wix: ['Site ID', 'API key'],
            prestashop: ['URL de la tienda', 'API key (webservice)'],
            mercadolibre: ['Client ID', 'Client secret', 'Código de autorización'],
            temu: ['App key', 'App secret'],
            walmart: ['Client ID', 'Client secret', 'Tipo de canal'],
        };

        function openIntegration(btn) {
            const key = btn.getAttribute('data-store');
            currentIntegrationStore = key;
            const name = btn.getAttribute('data-store-name');
            document.getElementById('integrationTitle').textContent = 'Conectar ' + name;
            document.getElementById('integrationLead').textContent = 'Ingresa los datos de ' + name + ' para conectarla.';
            const fields = integrationFieldsMap[key] || [];
            const container = document.getElementById('integrationFields');
            container.innerHTML = '';
            fields.forEach(function (label) {
                const wrap = document.createElement('div');
                wrap.style.marginBottom = '10px';
                const l = document.createElement('label');
                l.textContent = label;
                const input = document.createElement('input');
                input.type = 'text';
                input.placeholder = label;
                input.style.width = '100%';
                input.style.height = '42px';
                input.style.borderRadius = '10px';
                input.style.border = '1px solid #dfe3ee';
                input.style.padding = '0 12px';
                wrap.appendChild(l);
                wrap.appendChild(input);
                container.appendChild(wrap);
            });
            const overlay = document.getElementById('integrationOverlay');
            overlay.classList.add('show');
            overlay.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
            if (window._integrationTrapCleanup) window._integrationTrapCleanup();
            window._integrationTrapCleanup = window.trapFocus ? window.trapFocus(overlay) : function () {};
        }

        function closeIntegration() {
            const overlay = document.getElementById('integrationOverlay');
            overlay.classList.remove('show');
            overlay.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
            if (window._integrationTrapCleanup) { window._integrationTrapCleanup(); window._integrationTrapCleanup = null; }

        async function saveIntegration() {
            if (!currentIntegrationStore) return;
            const container = document.getElementById('integrationFields');
            const inputs = container.querySelectorAll('input');
            const credentials = {};
            const labels = integrationFieldsMap[currentIntegrationStore] || [];
            inputs.forEach(function (input, idx) {
                const label = labels[idx] || ('campo_' + idx);
                credentials[label] = input.value;
            });

            try {
                const res = await fetch(INTEGRATION_STORE_URL, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': @json(csrf_token()),
                    },
                    body: JSON.stringify({ store: currentIntegrationStore, credentials: credentials }),
                });
                if (!res.ok) {
                    alert('No se pudo guardar la integración.');
                    return;
                }
                window.location.reload();
            } catch (e) {
                alert('Sin conexión. Intenta de nuevo.');
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            const overlay = document.getElementById('integrationOverlay');
            if (overlay) {
                overlay.addEventListener('click', function (e) {
                    if (e.target === overlay) closeIntegration();
                });
            }
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') closeIntegration();
            });
        });
    </script>
@endpush