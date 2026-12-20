@php
    $period = request('period', 'month');
@endphp
<div class="date-range-filter" data-period="{{ $period }}">
    <div class="drf-periods">
        @foreach (['today'=>'Hoy','week'=>'Semana','month'=>'Mes','bimester'=>'Bimestre','quarter'=>'Trimestre','semester'=>'Semestre','year'=>'Año'] as $key => $label)
            <button type="button" class="drf-btn {{ $period === $key ? 'active' : '' }}" data-period="{{ $key }}">{{ $label }}</button>
        @endforeach
    </div>
    <div class="drf-nav">
        <button type="button" class="drf-nav-btn" data-nav="prev"><i class="fa-solid fa-chevron-left"></i></button>
        <button type="button" class="drf-nav-btn" data-nav="today">Hoy</button>
        <button type="button" class="drf-nav-btn" data-nav="next"><i class="fa-solid fa-chevron-right"></i></button>
    </div>
    <input type="hidden" name="period" value="{{ $period }}">
</div>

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
        return [new Date(y,m,1), new Date(y,m+1,0)];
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
    document.querySelectorAll('.date-range-filter').forEach(function (root) {
        const form = root.closest('form');
        if (!form) return;
        const fromInput = form.querySelector('[name="date_from"]');
        const toInput = form.querySelector('[name="date_to"]');
        let base = fromInput && fromInput.value ? new Date(fromInput.value) : new Date();
        let period = root.dataset.period || 'month';

        function apply() {
            const [s,e] = rangeFor(period, base);
            if (fromInput) fromInput.value = fmt(s);
            if (toInput) toInput.value = fmt(e);
            const hidden = root.querySelector('[name="period"]');
            if (hidden) hidden.value = period;
            root.dataset.period = period;
            root.querySelectorAll('.drf-btn').forEach(b => b.classList.toggle('active', b.dataset.period === period));
        }

        root.querySelectorAll('.drf-btn').forEach(b => {
            b.addEventListener('click', function () {
                period = b.dataset.period;
                base = new Date();
                apply();
            });
        });
        root.querySelectorAll('.drf-nav-btn').forEach(b => {
            b.addEventListener('click', function () {
                const nav = b.dataset.nav;
                if (nav === 'prev') base = shiftBase(period, base, -1);
                else if (nav === 'next') base = shiftBase(period, base, 1);
                else base = new Date();
                apply();
            });
        });
    });
})();
</script>
@endpush

<style>
    .date-range-filter { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; margin-bottom: 10px; }
    .drf-periods { display: flex; gap: 6px; flex-wrap: wrap; }
    .drf-btn { background: #f1f5f9; border: 1px solid #e2e8f0; border-radius: 8px; padding: 6px 10px; font-size: 12px; font-weight: 600; cursor: pointer; }
    .drf-btn.active { background: #1e3a8a; color: #fff; border-color: #1e3a8a; }
    .drf-nav-btn { background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 6px 10px; cursor: pointer; }
</style>