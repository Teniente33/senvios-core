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

        .wallet-profile{
            background:#081c3a;
            color:#fff;
            border-radius:30px;
            padding:32px;
            margin-bottom:28px;
            display:grid;
            grid-template-columns:1.4fr .8fr .8fr auto;
            gap:24px;
            align-items:center;
            box-shadow:0 18px 42px rgba(8,28,58,.18);
        }

        .wallet-number{
            font-size:26px;
            font-weight:900;
            margin-bottom:8px;
        }

        .wallet-user{
            font-size:18px;
            font-weight:800;
        }

        .wallet-email{
            color:#cbd5e1;
            font-size:14px;
            margin-top:4px;
        }

        .wallet-role{
            display:inline-block;
            margin-top:12px;
            background:rgba(255,255,255,.12);
            border:1px solid rgba(255,255,255,.18);
            border-radius:999px;
            padding:7px 12px;
            font-size:12px;
            font-weight:900;
        }

        .profile-label{
            color:#cbd5e1;
            font-size:12px;
            text-transform:uppercase;
            letter-spacing:1.5px;
            font-weight:900;
            margin-bottom:8px;
        }

        .profile-value{
            color:#fff;
            font-size:30px;
            font-weight:900;
        }

        .status-badge{
            border-radius:999px;
            padding:9px 14px;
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

        .kpi-grid{
            display:grid;
            grid-template-columns:repeat(4,minmax(0,1fr));
            gap:18px;
            margin-bottom:28px;
        }

        .kpi-card{
            background:#fff;
            border:1px solid #e7edf5;
            border-radius:24px;
            padding:24px;
            box-shadow:0 14px 34px rgba(15,23,42,.04);
        }

        .kpi-card span{
            display:block;
            color:#64748b;
            font-size:12px;
            letter-spacing:2px;
            text-transform:uppercase;
            font-weight:900;
            margin-bottom:10px;
        }

        .kpi-card strong{
            display:block;
            font-size:28px;
            font-weight:900;
            color:#081c3a;
        }

        .content-grid{
            display:grid;
            grid-template-columns:1.25fr .75fr;
            gap:24px;
            align-items:start;
        }

        .panel{
            background:#fff;
            border:1px solid #e7edf5;
            border-radius:26px;
            padding:26px;
            box-shadow:0 14px 34px rgba(15,23,42,.04);
        }

        .panel-header{
            display:flex;
            justify-content:space-between;
            align-items:flex-start;
            gap:14px;
            margin-bottom:22px;
        }

        .panel-title{
            font-size:20px;
            font-weight:900;
            color:#081c3a;
            margin-bottom:4px;
        }

        .panel-subtitle{
            color:#64748b;
            font-size:14px;
        }

        .wallet-table{
            width:100%;
            border-collapse:collapse;
        }

        .wallet-table th{
            background:#f8fafc;
            color:#64748b;
            font-size:12px;
            letter-spacing:1px;
            text-transform:uppercase;
            padding:15px;
            font-weight:900;
            border-bottom:1px solid #edf2f7;
        }

        .wallet-table td{
            padding:15px;
            border-bottom:1px solid #edf2f7;
            vertical-align:middle;
        }

        .folio{
            font-weight:900;
            color:#081c3a;
        }

        .money{
            font-weight:900;
            color:#081c3a;
        }

        .direction-credit{
            color:#047857;
            font-weight:900;
        }

        .direction-debit{
            color:#b91c1c;
            font-weight:900;
        }

        .mini-list{
            display:grid;
            gap:14px;
        }

        .mini-item{
            border:1px solid #edf2f7;
            background:#f8fafc;
            border-radius:18px;
            padding:16px;
        }

        .mini-item-top{
            display:flex;
            justify-content:space-between;
            gap:12px;
            margin-bottom:6px;
        }

        .mini-title{
            font-weight:900;
            color:#081c3a;
        }

        .mini-text{
            color:#64748b;
            font-size:13px;
        }

        .btn-back{
            background:#fff;
            border:1px solid #dbe5f0;
            border-radius:14px;
            padding:14px 22px;
            color:#081c3a;
            text-decoration:none;
            font-weight:900;
            display:inline-flex;
            align-items:center;
            justify-content:center;
            margin-bottom:20px;
        }

        .empty-state{
            text-align:center;
            padding:34px;
            color:#64748b;
        }

        @media(max-width:1200px){
            .wallet-profile{
                grid-template-columns:1fr 1fr;
            }

            .content-grid{
                grid-template-columns:1fr;
            }

            .kpi-grid{
                grid-template-columns:1fr 1fr;
            }
        }

        @media(max-width:768px){
            .finance-title{
                font-size:38px;
            }

            .wallet-profile{
                grid-template-columns:1fr;
            }

            .kpi-grid{
                grid-template-columns:1fr;
            }
        }
    </style>

    @php
        $role = $wallet->user?->getRoleNames()?->implode(', ');

        $statusLabels = [
            'active' => 'Activa',
            'inactive' => 'Inactiva',
            'suspended' => 'Suspendida',
        ];

        $netFlow = ($stats['total_credits'] ?? 0) - ($stats['total_debits'] ?? 0);

        $months = max(1, now()->diffInMonths($wallet->created_at) + 1);

        $monthlyAverage = ($stats['total_credits'] ?? 0) / $months;
    @endphp

    <div class="container-fluid">

        <a href="{{ route('admin.finance.wallets') }}" class="btn-back">
            ← Volver a wallets
        </a>

        <div class="mb-4">
            <div class="finance-kicker">Finanzas</div>
            <h1 class="finance-title">Detalle de Wallet</h1>
            <p class="finance-subtitle">
                Vista financiera individual con saldo, movimientos, recargas y actividad operativa.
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

        <div class="wallet-profile">

            <div>
                <div class="wallet-number">
                    {{ $wallet->wallet_number ?? 'WAL-' . str_pad($wallet->id, 8, '0', STR_PAD_LEFT) }}
                </div>

                <div class="wallet-user">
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
                <div class="profile-label">Saldo Actual</div>
                <div class="profile-value">
                    ${{ number_format($wallet->balance, 2) }}
                </div>
            </div>

            <div>
                <div class="profile-label">Moneda</div>
                <div class="profile-value">
                    {{ $wallet->currency }}
                </div>
            </div>

            <div class="text-end">
            <span class="status-badge status-{{ $wallet->status }}">
                {{ $statusLabels[$wallet->status] ?? ucfirst($wallet->status) }}
            </span>
            </div>

        </div>

        <div class="kpi-grid">

            <div class="kpi-card">
                <span>Total Recargado</span>
                <strong>${{ number_format($stats['total_credits'] ?? 0, 2) }}</strong>
            </div>

            <div class="kpi-card">
                <span>Total Consumido</span>
                <strong>${{ number_format($stats['total_debits'] ?? 0, 2) }}</strong>
            </div>

            <div class="kpi-card">
                <span>Flujo Neto</span>
                <strong>${{ number_format($netFlow, 2) }}</strong>
            </div>

            <div class="kpi-card">
                <span>Promedio Mensual</span>
                <strong>${{ number_format($monthlyAverage, 2) }}</strong>
            </div>

            <div class="kpi-card">
                <span>Movimientos</span>
                <strong>{{ number_format($stats['movements_count'] ?? 0) }}</strong>
            </div>

            <div class="kpi-card">
                <span>Solicitudes Recarga</span>
                <strong>{{ number_format($stats['recharges_count'] ?? 0) }}</strong>
            </div>

            <div class="kpi-card">
                <span>Pendiente Validar</span>
                <strong>${{ number_format($stats['pending_recharges_amount'] ?? 0, 2) }}</strong>
            </div>

            <div class="kpi-card">
                <span>Aprobado Histórico</span>
                <strong>${{ number_format($stats['approved_recharges_amount'] ?? 0, 2) }}</strong>
            </div>

        </div>

        <div class="content-grid">

            <div class="panel">

                <div class="panel-header">
                    <div>
                        <div class="panel-title">Ledger de movimientos</div>
                        <div class="panel-subtitle">
                            Últimos movimientos financieros de esta wallet.
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="wallet-table">
                        <thead>
                        <tr>
                            <th>Transacción</th>
                            <th>Tipo</th>
                            <th>Dirección</th>
                            <th>Monto</th>
                            <th>Antes</th>
                            <th>Después</th>
                            <th>Fecha</th>
                        </tr>
                        </thead>

                        <tbody>
                        @forelse($transactions as $transaction)
                            <tr>
                                <td>
                                    <span class="folio">
                                        {{ $transaction->transaction_number ?? 'TRX-' . str_pad($transaction->id, 8, '0', STR_PAD_LEFT) }}
                                    </span>
                                </td>

                                <td>{{ $transaction->type }}</td>

                                <td>
                                    <span class="direction-{{ $transaction->direction }}">
                                        {{ $transaction->direction === 'credit' ? 'Crédito' : 'Débito' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="money">
                                        ${{ number_format($transaction->amount, 2) }}
                                    </span>
                                </td>

                                <td>${{ number_format($transaction->balance_before, 2) }}</td>

                                <td>${{ number_format($transaction->balance_after, 2) }}</td>

                                <td>
                                    {{ $transaction->created_at?->format('d/m/Y H:i') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    <div class="empty-state">
                                        Esta wallet todavía no tiene movimientos.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $transactions->links() }}
                </div>

            </div>

            <div class="panel">

                <div class="panel-header">
                    <div>
                        <div class="panel-title">Recargas recientes</div>
                        <div class="panel-subtitle">
                            Últimas solicitudes asociadas a esta wallet.
                        </div>
                    </div>
                </div>

                <div class="mini-list">

                    @forelse($recharges as $recharge)

                        <div class="mini-item">
                            <div class="mini-item-top">
                                <div class="mini-title">
                                    {{ $recharge->recharge_number ?? 'REC-' . str_pad($recharge->id, 8, '0', STR_PAD_LEFT) }}
                                </div>

                                <div class="money">
                                    ${{ number_format($recharge->amount, 2) }}
                                </div>
                            </div>

                            <div class="mini-text">
                                Estado: {{ ucfirst($recharge->status) }}
                            </div>

                            <div class="mini-text">
                                Método: {{ strtoupper($recharge->method) }}
                            </div>

                            <div class="mini-text">
                                Fecha: {{ $recharge->created_at?->format('d/m/Y H:i') }}
                            </div>
                        </div>

                    @empty

                        <div class="empty-state">
                            No hay solicitudes de recarga.
                        </div>

                    @endforelse

                </div>

            </div>

        </div>

    </div>

@endsection
