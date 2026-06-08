<div class="card">
    <div class="card-header">
        Control global de wallets
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
            <tr>
                <th>ID</th>
                <th>Usuario</th>
                <th>Email</th>
                <th>Saldo</th>
                <th>Total Recargado</th>
                <th>Total Consumido</th>
                <th>Última Recarga</th>
                <th>Estado</th>
                <th>Creada</th>
                <th></th>
            </tr>
            </thead>

            <tbody>
            @forelse($wallets as $wallet)
                <tr>
                    <td>#{{ $wallet->id }}</td>
                    <td>{{ $wallet->user?->name ?? 'Sin usuario' }}</td>
                    <td>{{ $wallet->user?->email ?? '-' }}</td>
                    <td>${{ number_format($wallet->balance, 2) }}</td>
                    <td>${{ number_format($wallet->totalCredits(), 2) }}</td>
                    <td>${{ number_format($wallet->totalDebits(), 2) }}</td>
                    <td>
                        @php($lastRecharge = $wallet->lastRecharge())
                        {{ $lastRecharge ? $lastRecharge->created_at->format('d/m/Y H:i') : '-' }}
                    </td>
                    <td>{{ ucfirst($wallet->status) }}</td>
                    <td>{{ $wallet->created_at?->format('d/m/Y') }}</td>
                    <td>
                        <a href="{{ route('admin.finance.wallets.show', $wallet) }}" class="btn btn-sm btn-primary">
                            Ver detalle
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10">No hay wallets registradas.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $wallets->links() }}
</div>
