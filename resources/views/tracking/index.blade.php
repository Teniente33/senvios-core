<pre>
{{ isset($shipments) ? 'SI EXISTE' : 'NO EXISTE' }}
</pre>




@extends('layouts.app')

@section('content')

    <div class="container-fluid">

        {{-- HEADER --}}

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <div class="section-kicker">
                    // TRACKING
                </div>

                <h1 class="page-title">
                    Rastreo de envíos
                </h1>

                <p class="page-subtitle">
                    Consulta el estado en tiempo real de todos los envíos.
                </p>
            </div>

        </div>

        {{-- SEARCH CARD --}}

        <div class="tracking-search-card">

            <form>

                <div class="tracking-search-wrapper">

                    <div class="tracking-search-icon">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </div>

                    <input
                        type="text"
                        class="form-control tracking-input"
                        placeholder="Ingresa número de rastreo..."
                    >

                    <button
                        class="btn btn-track"
                        type="submit">

                        Rastrear

                    </button>

                </div>

            </form>

        </div>

        @include('tracking.partials.kpis.kpis-row')


        @include('tracking.partials.shipment-list', [
            'shipments' => $shipments ?? collect()
        ])





    </div>

@endsection

@push('styles')

    <style>

.page-title{
font-size:52px;
font-weight:900;
color:#081c3a;
}

.section-kicker{
color:#9ACD32;
letter-spacing:4px;
font-size:12px;
font-weight:700;
}

.tracking-search-card{
background:#fff;
border-radius:24px;
padding:20px;
border:1px solid #e7edf5;
margin-bottom:30px;
}

.tracking-search-wrapper{
display:flex;
align-items:center;
gap:15px;
}

.tracking-search-icon{
font-size:22px;
color:#081c3a;
}

.tracking-input{
height:60px;
border-radius:18px;
}

.btn-track{
background:#081c3a;
color:#fff;
border:none;
height:60px;
padding:0 30px;
border-radius:18px;
}

.recent-title{
font-size:22px;
font-weight:800;
margin-bottom:20px;
color:#081c3a;
}

.recent-title span{
color:#8090a5;
font-size:14px;
margin-left:10px;
}

.tracking-list{
display:flex;
flex-direction:column;
gap:16px;
}

.tracking-card{
background:#fff;
border-radius:24px;
padding:22px;
border:1px solid #e7edf5;
display:flex;
align-items:center;
justify-content:space-between;
}

.tracking-status-icon{
width:60px;
height:60px;
border-radius:18px;
background:#f3f9e8;
color:#9ACD32;
display:flex;
align-items:center;
justify-content:center;
font-size:24px;
}

.tracking-center{
flex:1;
margin-left:20px;
}

.tracking-row{
display:flex;
align-items:center;
gap:12px;
}

.tracking-row h5{
margin:0;
font-weight:800;
color:#081c3a;
}

.carrier-badge{
background:#eef3fb;
color:#081c3a;
padding:4px 12px;
border-radius:12px;
font-size:12px;
}

.tracking-dates{
display:flex;
gap:20px;
margin-top:8px;
color:#718096;
font-size:14px;
}

.days-number{
font-size:32px;
font-weight:900;
color:#081c3a;
}

.status-pill{
padding:10px 18px;
border-radius:40px;
font-weight:700;
}

.status-delivered{
background:#e8f7ee;
color:#1f8f4d;
}

.status-in_transit{
background:#eef3fb;
color:#0d4fd7;
}

.status-customs{
background:#fff8e7;
color:#b8860b;
}

.btn-track-detail{
background:#081c3a;
color:#fff;
padding:12px 20px;
border-radius:16px;
text-decoration:none;
}

/* ==========================================
   TRACKING KPI GRID
========================================== */

.shipment-status-grid{
    display:grid;
    grid-template-columns:repeat(4,minmax(0,1fr));
    gap:16px;
    margin-bottom:24px;
}

.shipment-status-card{
    background:#fff;
    border:1px solid #e7edf5;
    border-radius:20px;
    padding:18px;
    display:flex;
    align-items:center;
    gap:14px;
    transition:.2s ease;
}

.shipment-status-card:hover{
    transform:translateY(-3px);
    box-shadow:0 12px 30px rgba(15,23,42,.08);
}

.status-icon{
    width:54px;
    height:54px;
    border-radius:16px;
    background:#f3f9e8;
    color:#9ACD32;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:20px;
    flex-shrink:0;
}

.status-info span{
    display:block;
    font-size:12px;
    font-weight:800;
    text-transform:uppercase;
    color:#64748b;
}

.status-info strong{
    display:block;
    margin-top:4px;
    font-size:28px;
    font-weight:900;
    color:#081c3a;
}

.tracking-section-title{
    font-size:24px;
    font-weight:900;
    color:#081c3a;
    margin:24px 0 18px;
}

.tracking-section-title span{
    font-size:14px;
    color:#94a3b8;
    margin-left:8px;
}

@media(max-width:1200px){
    .shipment-status-grid{
        grid-template-columns:repeat(2,minmax(0,1fr));
    }
}

@media(max-width:768px){
    .shipment-status-grid{
        grid-template-columns:1fr;
    }
}

    </style>
@endpush

@push('scripts')
    <script>
public function index()
{
$shipments = Shipment::query()
->latest()
->take(20)
->get();
    dd($shipments->count());
return view(
'tracking.index',
compact('shipments')
);
}
    </script>
@endpush
