@php
    $period = request('period', 'month');
    $periods = [
        'today' => 'Hoy',
        'week' => 'Semana',
        'month' => 'Mes',
        'bimester' => 'Bimestre',
        'quarter' => 'Trimestre',
        'semester' => 'Semestre',
        'year' => 'Año',
        'custom' => 'Rango personalizado',
    ];
@endphp
<div class="period-selector" data-period="{{ $period }}">
    <select name="period" class="period-select">
        @foreach ($periods as $key => $label)
            <option value="{{ $key }}" @selected($period === $key)>{{ $label }}</option>
        @endforeach
    </select>

    <div class="period-nav" data-nav-wrap>
        <button type="button" class="period-nav-btn" data-nav="prev" aria-label="Anterior"><i class="fa-solid fa-chevron-left"></i></button>
        <span class="period-label" data-period-label>{{ $periods[$period] ?? 'Mes' }}</span>
        <button type="button" class="period-nav-btn" data-nav="next" aria-label="Siguiente"><i class="fa-solid fa-chevron-right"></i></button>
    </div>

    <div class="period-custom" data-custom-wrap style="{{ $period === 'custom' ? '' : 'display:none;' }}">
        <input type="date" name="date_from" value="{{ request('date_from') }}" title="Desde">
        <input type="date" name="date_to" value="{{ request('date_to') }}" title="Hasta">
    </div>
</div>

<input type="hidden" name="date_from" value="{{ request('date_from') }}" data-hidden-from>
<input type="hidden" name="date_to" value="{{ request('date_to') }}" data-hidden-to>

@push('scripts')
<script>
(function () {
    function startOfWeek(d){const x=new Date(d);const day=x.getDay();const diff=x.getDate()-day+(day===0?-6:1);x.setDate(diff);x.setHours(0,0,0,0);return x;}
    function endOfWeek(d){const s=startOfWeek(d);const e=new Date(s);e.setDate(s.getDate()+6);e.setHours(23,59,59,999);return e;}
    function fmt(d){return d.toISOString().slice(0,10);}
    function rangeFor(period, base){
        base = base || new Date();
        const y=base.getFullYear(), m=base.getMonth();
        if(period==='today'){const s=new Date(base);s.setHours(0,0,0,0);const e=new Date(base);e.setHours(23,59,59,999);return [s,e];}
        if(period==='week'){return [startOfWeek(base), endOfWeek(base)];}
        if(period==='month'){const s=new Date(y,m,1);const e=new Date(y,m+1,0,23,59,59,999);return [s,e];}
        if(period==='bimester'){const b=Math.floor(m/2);const s=new Date(y,b*2,1);const e=new Date(y,b*2+2,0,23,59,59,999);return [s,e];}
        if(period==='quarter'){const q=Math.floor(m/3);const s=new Date(y,q*3,1);const e=new Date(y,q*3+3,0,23,59,59,999);return [s,e];}
        if(period==='semester'){const s=new Date(y, m<6?0:6,1);const e=new Date(y, m<6?5:11, m<6?30:31,23,59,59,999);return [s,e];}
        if(period==='year'){const s=new Date(y,0,1);const e=new Date(y,11,31,23,59,59,999);return [s,e];}
        return null;
    }
    function shiftBase(period, base, dir){
        const d=new Date(base);
        if(period==='today'){d.setDate(d.getDate()+dir);return d;}
        if(period==='week'){d.setDate(d.getDate()+dir*7);return d;}
        if(period==='month'){d.setMonth(d.getMonth()+dir);return d;}
        if(period==='bimester'){d.setMonth(d.getMonth()+dir*2);return d;}
        if(period==='quarter'){d.setMonth(d.getMonth()+dir*3);return d;}
        if(period==='semester'){d.setMonth(d.getMonth()+dir*6);return d;}
        if(period==='year'){d.setFullYear(d.getFullYear()+dir);return d;}
        return d;
    }
    const labels = {today:'Hoy',week:'Semana',month:'Mes',bimester:'Bimestre',quarter:'Trimestre',semester:'Semestre',year:'Año',custom:'Rango personalizado'};

    document.querySelectorAll('.period-selector').forEach(function (root) {
        const form = root.closest('form');
        if (!form) return;
        const select = root.querySelector('.period-select');
        const navWrap = root.querySelector('[data-nav-wrap]');
        const customWrap = root.querySelector('[data-custom-wrap]');
        const hiddenFrom = form.querySelector('[data-hidden-from]');
        const hiddenTo = form.querySelector('[data-hidden-to]');
        const labelEl = root.querySelector('[data-period-label]');
        let base = hiddenFrom && hiddenFrom.value ? new Date(hiddenFrom.value) : new Date();
        let period = select.value;

        function apply() {
            if (period === 'custom') {
                navWrap.style.display = 'none';
                customWrap.style.display = '';
                const ci = customWrap.querySelectorAll('input');
                if (hiddenFrom) hiddenFrom.value = ci[0].value;
                if (hiddenTo) hiddenTo.value = ci[1].value;
            } else {
                navWrap.style.display = '';
                customWrap.style.display = 'none';
                const r = rangeFor(period, base);
                if (r) {
                    if (hiddenFrom) hiddenFrom.value = fmt(r[0]);
                    if (hiddenTo) hiddenTo.value = fmt(r[1]);
                }
            }
            if (labelEl) labelEl.textContent = labels[period] || period;
            select.value = period;
        }

        select.addEventListener('change', function () {
            period = select.value;
            base = new Date();
            apply();
        });

        root.querySelectorAll('[data-nav]').forEach(btn => {
            btn.addEventListener('click', function () {
                const nav = btn.dataset.nav;
                if (nav === 'prev') base = shiftBase(period, base, -1);
                else if (nav === 'next') base = shiftBase(period, base, 1);
                else base = new Date();
                apply();
            });
        });

        const ci = customWrap.querySelectorAll('input');
        ci.forEach(inp => inp.addEventListener('change', apply));

        apply();
    });
})();
</script>
@endpush

<style>
    .period-selector { display: flex; gap: 8px; align-items: center; flex-wrap: wrap; }
    .period-select { height: 40px; border: 1px solid #e2e8f0; border-radius: 10px; padding: 0 12px; font-size: 14px; background: #fff; }
    .period-nav { display: flex; align-items: center; gap: 6px; background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 0 8px; height: 40px; }
    .period-nav-btn { background: none; border: none; cursor: pointer; color: #1e3a8a; padding: 4px 6px; }
    .period-label { font-size: 13px; font-weight: 700; color: #1e3a8a; min-width: 80px; text-align: center; }
    .period-custom { display: flex; gap: 6px; }
    .period-custom input { height: 40px; border: 1px solid #e2e8f0; border-radius: 10px; padding: 0 10px; }
</style>