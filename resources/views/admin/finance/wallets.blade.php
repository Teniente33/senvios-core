@extends('layouts.app')

@section('content')

    <style>
        .finance-kicker{
            color:#ff6b00;
            font-size:12px;
            letter-spacing:4px;
            text-transform:uppercase;
            font-weight:900;
            margin-bottom:10px;
        }

        .finance-title{
            font-size:52px;
            font-weight:900;
            color:#081c3a;
            margin-bottom:4px;
        }

        .finance-subtitle{
            color:#64748b;
            font-size:16px;
            margin-bottom:28px;
        }

        .finance-tabs{
            display:flex;
            gap:12px;
            flex-wrap:wrap;
            margin-bottom:26px;
        }

        .finance-tab{
            background:#fff;
            border:1px solid #dbe5f0;
            border-radius:14px;
            padding:12px 18px;
            font-weight:800;
            color:#64748b;
            text-decoration:none;
        }

        .finance-tab.active{
            background:#081c3a;
            color:#fff;
        }

        .finance-kpi-grid{
            display:grid;
            grid-template-columns:repeat(4,minmax(0,1fr));
            gap:20px;
            margin-bottom:28px;
        }

        .finance-kpi{
            background:#fff;
            border:1px solid #e7edf5;
            border-radius:24px;
            padding:24px;
            box-shadow:0 14px 34px rgba(15,23,42,.04);
        }

        .finance-kpi span{
            display:block;
            color:#64748b;
            font-size:12px;
            letter-spacing:2px;
            text-transform:uppercase;
            font-weight:900;
            margin-bottom:10px;
        }

        .finance-kpi strong{
            display:block;
            font-size:30px;
            font-weight:900;
            color:#081c3a;
        }

        .filter-box{
            background:#fff;
            border:1px solid #e7edf5;
            border-radius:24px;
            padding:24px;
            margin-bottom:28px;
        }

        .filter-grid{
            display:grid;
            grid-template-columns:2fr 1fr auto auto;
            gap:14px;
            align-items:end;
        }

        .filter-grid label{
            display:block;
            font-size:13px;
            color:#64748b;
            font-weight:800;
            margin-bottom:8px;
        }

        .filter-grid input,
        .filter-grid select{
            width:100%;
            height:50px;
            border-radius:14px;
            border:1px solid #dbe5f0;
            padding:0 16px;
            outline:none;
            background:#fff;
        }

        .filter-grid input:focus,
        .filter-grid select:focus{
            border-color:#ff6b00;
            box-shadow:0 0 0 3px rgba(255,107,0,.12);
        }

        .btn-filter{
            height:50px;
            background:#081c3a;
            color:#fff;
            border:none;
            border-radius:14px;
            padding:0 22px;
            font-weight:900;
        }

        .btn-clear{
            height:50px;
            background:#fff;
            color:#081c3a;
            border:1px solid #dbe5f0;
            border-radius:14px;
            padding:0 22px;
            font-weight:900;
            text-decoration:none;
            display:flex;
            align-items:center;
        }

        .wallet-list{
            display:grid;
            gap:22px;
        }

        .wallet-card{
            background:#fff;
            border:1px solid #e7edf5;
            border-radius:28px;
            padding:26px;
            box-shadow:0 14px 34px rgba(15,23,42,.05);
        }

        .wallet-top{
            display:grid;
            grid-template-columns:1.3fr .8fr .8fr .8fr auto;
            gap:22px;
            align-items:center;
        }

        .wallet-number{
            font-size:20px;
            font-weight:900;
            color:#081c3a;
            margin-bottom:6px;
        }

        .wallet-name{
            font-size:16px;
            font-weight:900;
            color:#081c3a;
        }

        .wallet-email{
            color:#64748b;
            font-size:13px;
        }

        .wallet-role{
            display:inline-block;
            margin-top:8px;
            background:#eef4ff;
            color:#1d4ed8;
            border-radius:999px;
            padding:6px 10px;
            font-size:12px;
            font-weight:900;
        }

        .metric-label{
            color:#64748b;
            font-size:12px;
            text-transform:uppercase;
            letter-spacing:1.5px;
            font-weight:900;
            margin-bottom:7px;
        }

        .metric-value{
            color:#081c3a;
            font-size:24px;
            font-weight:900;
        }

        .metric-small{
            color:#64748b;
            font-size:13px;
            margin-top:4px;
        }

        .status-badge{
            border-radius:999px;
            padding:8px 13px;
            font-size:12px;
            font-weight:900;
            display:inline-block;
        }

        .status-active{
            background:#ecfdf5;
            color:#047857;
        }

        .status-inactive{
            background:#f1f5f9;
            color:#475569;
        }

        .status-suspended{
            background:#fef2f2;
            color:#b91c1c;
        }

        .wallet-bottom{
            display:grid;
            grid-template-columns:repeat(5,minmax(0,1fr));
            gap:14px;
            margin-top:24px;
            padding-top:24px;
            border-top:1px solid #edf2f7;
        }

        .mini-box{
            background:#f8fafc;
            border:1px solid #edf2f7;
            border-radius:18px;
            padding:16px;
        }

        .mini-box span{
            display:block;
            color:#64748b;
            font-size:12px;
            font-weight:900;
            text-transform:uppercase;
            letter-spacing:1px;
            margin-bottom:6px;
        }

        .mini-box strong{
            display:block;
            color:#081c3a;
            font-weight:900;
            font-size:15px;
        }

        .btn-view{
            background:#081c3a;
            color:#fff;
            border:none;
            border-radius:14px;
            padding:13px 18px;
            text-decoration:none;
            font-weight:900;
            display:inline-flex;
            align-items:center;
            justify-content:center;
            white-space:nowrap;
        }

        .btn-view:hover{
            color:#fff;
            background:#0f2e5f;
        }

        .empty-state{
            background:#fff;
            border:1px solid #e7edf5;
            border-radius:24px;
            padding:44px;
            text-align:center;
            color:#64748b;
        }

        @media(max-width:1200px){
            .wallet-top{
                grid-template-columns:1fr 1fr;
            }

            .wallet-bottom{
                grid-template-columns:1fr 1fr;
            }

            .filter-grid{
                grid-template-columns:1fr 1fr;
            }
        }

        @media(max-width:768px){
            .finance-title{
                font-size:38px;
            }

            .finance-kpi-grid{
                grid-template-columns:1fr;
            }

            .wallet-top{
                grid-template-columns:1fr;
            }

            .wallet-bottom{
                grid-template-columns:1fr;
            }

            .filter-grid{
                grid-template-columns:1fr;
            }

            .btn-filter,
            .btn-clear{
                width:100%;
                justify-content:center;
            }
        }
    </style>

    @php
        $statusLabels = [
            'active' => 'Activa',
            'inactive' => 'Inactiva',
            'suspended' => 'Suspendida',
        ];
    @endphp

    <div class="container-fluid">

        <div class="mb-4">
            <div class="finance-kicker">Finanzas</div>
            <h1 class="finance-title">Wallets de la Plataforma</h1>
            <p class="finance-subtitle">
                Control premium de saldos, recargas, consumos, actividad financiera y riesgo operativo por wallet.
            </p>
        </div>

        <div class="finance-tabs">
            <a href="{{ route('admin.finance.dashboard') }}" class="finance-tab">
                Dashboard
            </a>

            <a href="{{ route('admin.finance.wallets') }}" class="finance-tab active">
                Wallets
            </a>

            <a href="{{ route('admin.finance.movements') }}" class="finance-tab">
                Movimientos
            </a>

            <a href="{{ route('admin.finance.recharges.index') }}" class="finance-tab">
                Recargas
            </a>
        </div>

        <div class="finance-kpi-grid">

            <div class="finance-kpi">
                <span>Saldo Plataforma</span>
                <strong>${{ number_format($stats['total_balance'] ?? 0, 2) }}</strong>
            </div>

            <div class="finance-kpi">
                <span>Wallets Activas</span>
                <strong>{{ number_format($stats['active_wallets'] ?? 0) }}</strong>
            </div>

            <div class="finance-kpi">
                <span>Total Recargado</span>
                <strong>${{ number_format($stats['total_credits'] ?? 0, 2) }}</strong>
            </div>

            <div class="finance-kpi">
                <span>Total Consumido</span>
                <strong>${{ number_format($stats['total_debits'] ?? 0, 2) }}</strong>
            </div>

        </div>

        <div class="filter-box">
            <form method="GET" action="{{ route('admin.finance.wallets') }}">
                <div class="filter-grid">

                    <div>
                        <label>Buscar wallet, cliente o email</label>
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Ej. WAL-00000001, cliente@senvios.com"
                        >
                    </div>

                    <div>
                        <label>Estado</label>
                        <select name="status">
                            <option value="">Todos</option>
                            <option value="active" @selected(request('status') === 'active')>Activa</option>
                            <option value="inactive" @selected(request('status') === 'inactive')>Inactiva</option>
                            <option value="suspended" @selected(request('status') === 'suspended')>Suspendida</option>
                        </select>
                    </div>

                    <div>
                        <button type="submit" class="btn-filter">
                            Filtrar
                        </button>
                    </div>

                    <div>
                        <a href="{{ route('admin.finance.wallets') }}" class="btn-clear">
                            Limpiar
                        </a>
                    </div>

                </div>
            </form>
        </div>

        <div class="wallet-list">

            @forelse($wallets as $wallet)

                @php
                    $credits = $wallet->credits_total ?? 0;
                    $debits = $wallet->debits_total ?? 0;
                    $months = max(1, now()->diffInMonths($wallet->created_at) + 1);
                    $monthlyAverage = $credits / $months;
                    $netFlow = $credits - $debits;
                    $lastRecharge = $wallet->latestRechargeTransaction;
                    $lastMovement = $wallet->latestTransaction;
                    $role = $wallet->user?->getRoleNames()?->implode(', ');
                @endphp

                <div class="wallet-card">

                    <div class="wallet-top">

                        <div>
                            <div class="wallet-number">
                                {{ $wallet->wallet_number ?? 'WAL-' . str_pad($wallet->id, 8, '0', STR_PAD_LEFT) }}
                            </div>

                            <div class="wallet-name">
                                {{ $wallet->user?->name ?? 'Sin usuario' }}
                            </div>

                            <div class="wallet-email">
                                {{ $wallet->user?->email ?? '-' }}
                            </div>

                            @if($role)
                                <span class="wallet-role">
                                {{ $role }}
                            </span>
                            @endif
                        </div>

                        <div>
                            <div class="metric-label">Saldo Actual</div>
                            <div class="metric-value">
                                ${{ number_format($wallet->balance, 2) }}
                            </div>
                            <div class="metric-small">
                                {{ $wallet->currency }}
                            </div>
                        </div>

                        <div>
                            <div class="metric-label">Total Recargado</div>
                            <div class="metric-value">
                                ${{ number_format($credits, 2) }}
                            </div>
                            <div class="metric-small">
                                Prom. mensual: ${{ number_format($monthlyAverage, 2) }}
                            </div>
                        </div>

                        <div>
                            <div class="metric-label">Total Consumido</div>
                            <div class="metric-value">
                                ${{ number_format($debits, 2) }}
                            </div>
                            <div class="metric-small">
                                Flujo neto: ${{ number_format($netFlow, 2) }}
                            </div>
                        </div>

                        <div class="text-end">
                        <span class="status-badge status-{{ $wallet->status }}">
                            {{ $statusLabels[$wallet->status] ?? ucfirst($wallet->status) }}
                        </span>

                            <div class="mt-3">
                                <a
                                    href="{{ route('admin.finance.wallets.show', $wallet) }}"
                                    class="btn-view"
                                >
                                    Ver detalle
                                </a>
                            </div>
                        </div>

                    </div>

                    <div class="wallet-bottom">

                        <div class="mini-box">
                            <span>Última Recarga</span>
                            <strong>
                                @if($lastRecharge)
                                    ${{ number_format($lastRecharge->amount, 2) }}
                                @else
                                    -
                                @endif
                            </strong>
                            <small class="text-muted">
                                {{ $lastRecharge?->created_at?->format('d/m/Y H:i') ?? 'Sin recargas' }}
                            </small>
                        </div>

                        <div class="mini-box">
                            <span>Último Movimiento</span>
                            <strong>
                                {{ $lastMovement?->transaction_number ?? '-' }}
                            </strong>
                            <small class="text-muted">
                                {{ $lastMovement?->type ?? 'Sin movimiento' }}
                                @if($lastMovement)
                                    · ${{ number_format($lastMovement->amount, 2) }}
                                @endif
                            </small>
                        </div>

                        <div class="mini-box">
                            <span>Movimientos</span>
                            <strong>{{ $wallet->movements_count ?? 0 }}</strong>
                            <small class="text-muted">
                                Ledger financiero
                            </small>
                        </div>

                        <div class="mini-box">
                            <span>Solicitudes</span>
                            <strong>{{ $wallet->recharge_requests_count ?? 0 }}</strong>
                            <small class="text-muted">
                                Pendientes: {{ $wallet->pending_recharges_count ?? 0 }}
                            </small>
                        </div>

                        <div class="mini-box">
                            <span>Creación</span>
                            <strong>{{ $wallet->created_at?->format('d/m/Y') }}</strong>
                            <small class="text-muted">
                                {{ $wallet->created_at?->diffForHumans() }}
                            </small>
                        </div>

                    </div>

                </div>

            @empty

                <div class="empty-state">
                    No se encontraron wallets con los filtros seleccionados.
                </div>

            @endforelse

        </div>

        <div class="mt-4">
            {{ $wallets->links() }}
        </div>

    </div>

@endsection

