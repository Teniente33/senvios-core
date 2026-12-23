/* Senvios Corporativo · iconografía Lucide y ajustes discretos.
   Solo se carga cuando el skin Business está activo. No altera datos ni lógica. */
(function () {
    'use strict';

    if (!document.body || !document.body.classList.contains('skin-corporativo')) return;

    var ICONS = {
        'fa-house': 'house',
        'fa-boxes-stacked': 'boxes',
        'fa-calculator': 'calculator',
        'fa-cube': 'package',
        'fa-paper-plane': 'send',
        'fa-location-dot': 'map-pin',
        'fa-truck-pickup': 'truck',
        'fa-triangle-exclamation': 'triangle-alert',
        'fa-coins': 'coins',
        'fa-wallet': 'wallet',
        'fa-receipt': 'receipt',
        'fa-file-invoice-dollar': 'file-text',
        'fa-briefcase': 'briefcase',
        'fa-chart-line': 'trending-up',
        'fa-chart-pie': 'pie-chart',
        'fa-file-invoice': 'file-text',
        'fa-store': 'store',
        'fa-circle-info': 'info',
        'fa-gauge-high': 'gauge',
        'fa-truck-fast': 'truck',
        'fa-bullhorn': 'megaphone',
        'fa-money-bill-transfer': 'arrow-left-right',
        'fa-gear': 'settings',
        'fa-user': 'user',
        'fa-shield-halved': 'shield',
        'fa-map-location-dot': 'map',
        'fa-bell': 'bell',
        'fa-print': 'printer',
        'fa-truck': 'truck',
        'fa-palette': 'palette',
        'fa-clock': 'clock',
        'fa-plus': 'plus',
        'fa-copy': 'copy',
        'fa-circle-user': 'circle-user',
        'fa-user-group': 'users',
        'fa-tag': 'tag',
        'fa-angles-left': 'chevrons-left',
        'fa-angles-right': 'chevrons-right',
        'fa-xmark': 'x',
        'fa-chevron-down': 'chevron-down',
        'fa-chevron-right': 'chevron-right',
        'fa-check': 'check',
        'fa-box': 'package',
        'fa-weight-hanging': 'weight',
        'fa-circle-check': 'circle-check',
        'fa-floppy-disk': 'save',
        'fa-magnifying-glass': 'search',
        'fa-search': 'search',
        'fa-download': 'download',
        'fa-filter': 'filter',
        'fa-arrow-right': 'arrow-right',
        'fa-arrow-left': 'arrow-left',
        'fa-eye': 'eye',
        'fa-eye-slash': 'eye-off',
        'fa-pen': 'pencil',
        'fa-pen-to-square': 'square-pen',
        'fa-trash': 'trash-2',
        'fa-trash-can': 'trash-2',
        'fa-rotate': 'rotate-cw',
        'fa-rotate-right': 'rotate-cw',
        'fa-circle-exclamation': 'circle-alert',
        'fa-circle-xmark': 'circle-xmark',
        'fa-lock': 'lock',
        'fa-envelope': 'mail',
        'fa-phone': 'phone',
        'fa-calendar': 'calendar',
        'fa-clock-rotate-left': 'history',
        'fa-money-bill': 'banknote',
        'fa-credit-card': 'credit-card',
        'fa-building': 'building-2',
        'fa-warehouse': 'warehouse',
        'fa-road': 'route',
        'fa-map': 'map',
        'fa-ellipsis': 'ellipsis',
        'fa-ellipsis-vertical': 'ellipsis-vertical'
    };

    var ROOTS = [
        '.senvios-sidebar',
        '.topbar-senvios',
        '.mobile-footer',
        '.page-head',
        '.dash-hero',
        '.acct-tabs',
        '.acct-head'
    ];

    function replaceIcons() {
        if (!window.lucide || typeof window.lucide.createIcons !== 'function') return;

        var roots = document.querySelectorAll(ROOTS.join(','));
        Array.prototype.forEach.call(roots, function (root) {
            var nodes = root.querySelectorAll('i[class*="fa-"]');
            Array.prototype.forEach.call(nodes, function (node) {
                if (node.closest('.lucide-replaced')) return;
                var classes = (node.className || '').split(/\s+/);
                var lucideName = null;
                for (var i = 0; i < classes.length; i++) {
                    if (ICONS[classes[i]]) { lucideName = ICONS[classes[i]]; break; }
                }
                if (!lucideName) return;

                var holder = document.createElement('i');
                holder.setAttribute('data-lucide', lucideName);
                holder.setAttribute('aria-hidden', 'true');
                holder.className = 'corp-lucide' + (node.classList.contains('sb-group-chevron') ? ' sb-group-chevron' : '');
                node.parentNode.replaceChild(holder, node);
            });
        });

        try {
            window.lucide.createIcons();
            Array.prototype.forEach.call(document.querySelectorAll('svg.lucide'), function (svg) {
                svg.classList.add('lucide-replaced');
            });
        } catch (e) {}
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', replaceIcons);
    } else {
        replaceIcons();
    }
})();
