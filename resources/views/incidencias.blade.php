@extends('layouts.app')

@section('title', 'Incidencias · Senvios')

@section('content')
    <div class="simple-page">
        <span class="section-kicker">// INCIDENCIAS</span>
        <h1 class="page-title">Reportar incidencia</h1>
        <p class="subtitle">Muy pronto podrás reportar y dar seguimiento a incidencias de tus envíos desde aquí.</p>
        <a href="{{ route('dashboard') }}" class="back-link"><i class="fa-solid fa-arrow-left"></i> Volver al inicio</a>
    </div>
@endsection

@push('styles')
    <style>
        .simple-page { max-width: 900px; }
        .section-kicker { color: var(--violet); font-size: 12px; letter-spacing: 4px; text-transform: uppercase; }
        .page-title { font-size: 40px; font-weight: 800; color: var(--ink); margin: 6px 0 8px; }
        .subtitle { color: var(--muted); margin-bottom: 20px; }
        .back-link { color: var(--violet); font-weight: 600; text-decoration: none; }
        @media (max-width: 768px) { .page-title { font-size: 28px; } }
    </style>
@endpush
