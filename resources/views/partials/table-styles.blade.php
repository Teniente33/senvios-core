<style>
    .table-toolbar { display:flex; flex-wrap:wrap; gap:10px; align-items:center; margin-bottom:16px; background:#fff; border:1px solid #e2e8f0; border-radius:18px; padding:14px; box-shadow:0 2px 6px rgba(15,23,42,.05), 0 10px 26px rgba(15,23,42,.06); }
    .table-toolbar .toolbar-row { display:flex; flex-wrap:wrap; gap:10px; align-items:center; width:100%; }
    .table-toolbar .search-input { flex:1; min-width:200px; height:42px; padding:0 14px; border:1px solid #e2e8f0; border-radius:12px; font-size:14px; }
    .table-filters { display:flex; flex-wrap:wrap; gap:8px; }
    .table-filters select, .table-filters input { height:42px; padding:0 12px; border:1px solid #e2e8f0; border-radius:12px; font-size:13.5px; background:#fff; }
    .table-toolbar select { height:42px; padding:0 12px; border:1px solid #e2e8f0; border-radius:12px; font-size:13.5px; background:#fff; }
    .table-card { background:#fff; border:1px solid #e2e8f0; border-radius:20px; padding:12px; overflow-x:auto; box-shadow:0 2px 6px rgba(15,23,42,.05), 0 10px 26px rgba(15,23,42,.06); }
    .senvios-table { width:100%; border-collapse:separate; border-spacing:0; font-size:13px; }
    .senvios-table thead th { background:#f8fafc; color:#475569; font-size:12px; text-transform:uppercase; letter-spacing:.6px; font-weight:700; padding:12px 16px; text-align:left; border-bottom:1px solid #e2e8f0; position:sticky; top:0; z-index:2; white-space:nowrap; }
    .senvios-table tbody td { padding:12px 16px; border-bottom:1px solid #f1f5f9; vertical-align:middle; color:#1e1b4b; }
    .senvios-table tbody tr:hover { background:#fafafa; }
    .senvios-table .amount { text-align:right; font-variant-numeric:tabular-nums; }
    .senvios-table .actions { white-space:nowrap; }
    .btn-compact { display:inline-flex; align-items:center; gap:6px; height:38px; padding:0 12px; border-radius:10px; font-size:12.5px; font-weight:700; text-decoration:none; border:1px solid #e2e8f0; background:#fff; color:#1e1b4b; cursor:pointer; }
    .btn-compact.primary { background:var(--btn-gradient); color:#fff; border-color:transparent; box-shadow:0 4px 14px rgba(124,58,237,.25); }
    .btn-compact.primary:hover { filter:brightness(.94); background:var(--btn-gradient); color:#fff; }
    .btn-compact:hover { background:#f5f3ff; }
    .empty-state-pro { text-align:center; padding:40px 20px; color:#64748b; }
    .empty-state-pro i { font-size:40px; margin-bottom:12px; color:#94a3b8; }
    .empty-state-pro h3 { color:#1e1b4b; font-size:18px; margin:6px 0; }
    .ctx-menu { position:relative; display:inline-block; }
    .ctx-trigger { background:none; border:1px solid #e2e8f0; border-radius:8px; padding:4px 8px; cursor:pointer; }
    .ctx-dropdown { display:none; position:absolute; right:0; top:100%; background:#fff; border:1px solid #e2e8f0; border-radius:10px; box-shadow:0 8px 24px rgba(15,23,42,.12); min-width:160px; z-index:20; }
    .ctx-menu.open .ctx-dropdown { display:block; }
    .ctx-dropdown a, .ctx-dropdown button { display:block; width:100%; text-align:left; padding:8px 12px; font-size:13px; color:#1e1b4b; background:none; border:none; cursor:pointer; text-decoration:none; }
    .ctx-dropdown a:hover, .ctx-dropdown button:hover { background:#f5f3ff; }
    /* Estados de recoleccion */
    .pill.scheduled, .pill.pending { background:#fff7ed; color:#ea580c; }
    .pill.confirmed, .pill.programada { background:#eff6ff; color:#2563eb; }
    .pill.in_progress { background:#f5f3ff; color:#7c3aed; }
    .pill.collected { background:#ecfdf5; color:#059669; }
    .pill.cancelled { background:#f1f5f9; color:#64748b; }
    .pill.failed { background:#fff1f2; color:#9f1239; }
    .pill.requires_attention { background:#fff7ed; color:#ea580c; }
    .mobile-cards { display:none; }
    @media (max-width: 768px) {
        .senvios-table { display:none; }
        .mobile-cards { display:block; }
        .mobile-card { background:#fff; border:1px solid #e2e8f0; border-radius:14px; padding:14px; margin-bottom:10px; }
        .mobile-card .mc-row { display:flex; justify-content:space-between; gap:8px; padding:4px 0; font-size:13px; }
        .mobile-card .mc-label { color:#64748b; font-weight:600; }
    }
    .pagination-bar { display:flex; justify-content:space-between; align-items:center; margin-top:12px; flex-wrap:wrap; gap:8px; }
    .pagination-bar select { padding:6px 8px; border:1px solid #e2e8f0; border-radius:8px; }
</style>
<script>
    document.addEventListener('click', function(e){
        document.querySelectorAll('.ctx-menu.open').forEach(function(m){
            if(!m.contains(e.target)) m.classList.remove('open');
        });
    });
    function toggleCtx(el){ el.closest('.ctx-menu').classList.toggle('open'); }
</script>