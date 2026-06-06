@extends('layouts.app')

@section('content')

    <div class="integration-page">

        <div class="integration-header">

            <div>
                <div class="section-kicker">
                    // SENVIOS INTEGRATIONS HUB
                </div>

                <h1>
                    Integraciones
                </h1>

                <p>
                    Administra carriers, APIs,
                    cuentas y conexiones activas.
                </p>
            </div>

            <a
                href="{{ route('admin.carriers.create') }}"
                class="btn-create">

                <i class="fa-solid fa-plug-circle-plus"></i>

                Nueva Integración

            </a>

        </div>

        <div class="kpi-grid">

            <div class="kpi-card">
                <span>Carriers</span>
                <strong>{{ $carriers->count() }}</strong>
            </div>

            <div class="kpi-card">
                <span>Cuentas</span>
                <strong>
                    {{ $carriers->sum(fn($c)=>$c->accounts->count()) }}
                </strong>
            </div>

            <div class="kpi-card">
                <span>Producción</span>
                <strong>
                    {{
                    $carriers->sum(
                        fn($c)=>
                        $c->accounts
                        ->where('environment','production')
                        ->count()
                    )
                    }}
                </strong>
            </div>

            <div class="kpi-card">
                <span>Sandbox</span>
                <strong>
                    {{
                    $carriers->sum(
                        fn($c)=>
                        $c->accounts
                        ->where('environment','sandbox')
                        ->count()
                    )
                    }}
                </strong>
            </div>

            <div class="kpi-card">
                <span>Activos</span>
                <strong class="green">
                    {{
                    $carriers->where(
                        'status',
                        'active'
                    )->count()
                    }}
                </strong>
            </div>

        </div>

        <div class="filter-bar">

            <button class="active">
                Todos
            </button>

            <button>DHL</button>

            <button>FedEx</button>

            <button>Estafeta</button>

            <button>Copa</button>

            <button>ZR</button>

        </div>

        <div class="integration-grid">

            @foreach($carriers as $carrier)

                @foreach($carrier->accounts as $account)

                    <div class="integration-card">

                        <div class="card-top">

                            <div>

                                <h3>
                                    {{ $carrier->name }}
                                </h3>

                                <small>
                                    {{ $carrier->carrier_type }}
                                </small>

                            </div>

                            <span
                                class="
                            badge-status
                            {{ $carrier->status }}
                            ">

                            {{ $carrier->status }}

                        </span>

                        </div>

                        <div class="info-row">

                            <span>Alias</span>

                            <strong>
                                {{ $account->alias }}
                            </strong>

                        </div>

                        <div class="info-row">

                            <span>Cuenta</span>

                            <strong>

                                {{ $account->account_number }}

                            </strong>

                        </div>

                        <div class="info-row">

                            <span>Ambiente</span>

                            <strong>

                                {{ $account->environment }}

                            </strong>

                        </div>

                        <div class="info-row">

                            <span>Credenciales</span>

                            <strong>

                                {{ $account->credentials->count() }}

                            </strong>

                        </div>

                        <div class="actions">

                            <button
                                class="btn-view">

                                <i class="fa-solid fa-eye"></i>

                                Ver

                            </button>

                            <button
                                class="btn-test">

                                <i class="fa-solid fa-plug-circle-check"></i>

                                Probar

                            </button>

                            <a
                                href="{{ route('admin.carriers.edit',$carrier) }}"
                                class="btn-edit">

                                Editar

                            </a>

                        </div>

                    </div>

                @endforeach

            @endforeach

        </div>

    </div>

@endsection
