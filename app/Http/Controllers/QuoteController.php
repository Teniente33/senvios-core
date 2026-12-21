<?php

namespace App\Http\Controllers;

use App\Models\Quote;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Http\Request;

class QuoteController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $isAdmin = $user->hasRole('super_admin');

        $base = $isAdmin ? Quote::query() : Quote::where('user_id', $user->id);

        // KPIs (sin filtros)
        $totalQuotes = (clone $base)->count();
        $shipmentBase = $isAdmin ? Shipment::query() : Shipment::where('user_id', $user->id);
        $shipmentStats = (clone $shipmentBase)
            ->whereNotNull('quote_id')
            ->selectRaw('count(*) as shipments, count(distinct quote_id) as converted')
            ->first();
        $shipmentsFromQuotes = (int) ($shipmentStats->shipments ?? 0);
        $convertedQuotes = (int) ($shipmentStats->converted ?? 0);
        $conversionRate = $totalQuotes > 0 ? round(($convertedQuotes / $totalQuotes) * 100, 1) : 0;

        $stats = [
            'quotes' => $totalQuotes,
            'shipments' => $shipmentsFromQuotes,
            'conversions' => $convertedQuotes,
            'rate' => $conversionRate,
        ];

        // Filtros
        $query = (clone $base)->with('user');

        if ($search = $request->input('search')) {
            $query->where('quote_number', 'like', '%' . $search . '%');
        }
        if ($carrier = $request->input('carrier')) {
            $query->where('carrier', 'like', '%' . $carrier . '%');
        }
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        if ($from = $request->input('date_from')) {
            $query->whereDate('created_at', '>=', $from);
        }
        if ($to = $request->input('date_to')) {
            $query->whereDate('created_at', '<=', $to);
        }

        // Ordenamiento
        $sort = $request->input('sort', 'created_at');
        $dir = $request->input('dir', 'desc');
        if (! in_array($sort, ['quote_number', 'created_at', 'total', 'carrier', 'status'], true)) {
            $sort = 'created_at';
        }
        if (! in_array($dir, ['asc', 'desc'], true)) {
            $dir = 'desc';
        }
        $query->orderBy($sort, $dir);

        $perPage = (int) $request->input('per_page', 10);
        if (! in_array($perPage, [10, 25, 50, 100], true)) {
            $perPage = 10;
        }

        $quotes = $query->paginate($perPage)->withQueryString();

        // Lista de carriers para filtro
        $carriers = (clone $base)->select('carrier')->distinct()->pluck('carrier')->filter()->values();

        return view('quotes.index', compact('quotes', 'stats', 'carriers'));
    }

    public function create()
    {
        $defaultOriginZip = $this->mostUsedPostalCode('origin');
        $defaultDestinationZip = $this->mostUsedPostalCode('destination');

        return view('quotes.create', compact('defaultOriginZip', 'defaultDestinationZip'));
    }

    /**
     * Código postal más usado. Busca primero en el historial del usuario y
     * luego en el historial general. Si no hay datos, usa un valor por defecto.
     */
    private function mostUsedPostalCode(string $side): string
    {
        $quoteColumn = $side === 'origin' ? 'origin_postal_code' : 'destination_postal_code';
        $shipmentColumn = $side === 'origin' ? 'sender_postal_code' : 'receiver_postal_code';
        $fallback = $side === 'origin' ? '62000' : '77001';
        $userId = auth()->id();

        $queries = [Quote::query(), Shipment::query()];

        foreach ($queries as $index => $query) {
            $column = $index === 0 ? $quoteColumn : $shipmentColumn;

            if ($userId) {
                $userValue = (clone $query)
                    ->where('user_id', $userId)
                    ->whereNotNull($column)->where($column, '!=', '')
                    ->selectRaw("$column as cp, COUNT(*) as total")
                    ->groupBy($column)->orderByDesc('total')
                    ->value('cp');

                if ($userValue) {
                    return $userValue;
                }
            }

            $globalValue = (clone $query)
                ->whereNotNull($column)->where($column, '!=', '')
                ->selectRaw("$column as cp, COUNT(*) as total")
                ->groupBy($column)->orderByDesc('total')
                ->value('cp');

            if ($globalValue) {
                return $globalValue;
            }
        }

        return $fallback;
    }

    public function export(Request $request)
    {
        $user = $request->user();
        $isAdmin = $user->hasRole('super_admin');
        $base = $isAdmin ? Quote::query() : Quote::where('user_id', $user->id);
        $query = (clone $base)->with('user');

        if ($search = $request->input('search')) {
            $query->where('quote_number', 'like', '%' . $search . '%');
        }
        if ($carrier = $request->input('carrier')) {
            $query->where('carrier', 'like', '%' . $carrier . '%');
        }
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        if ($from = $request->input('date_from')) {
            $query->whereDate('created_at', '>=', $from);
        }
        if ($to = $request->input('date_to')) {
            $query->whereDate('created_at', '<=', $to);
        }

        $quotes = $query->latest()->get();

        $filename = 'cotizaciones_' . now()->format('Ymd_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($quotes) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Folio', 'Fecha', 'Usuario', 'Origen', 'Destino', 'Peso', 'Paquetería', 'Total', 'Estado']);
            foreach ($quotes as $q) {
                fputcsv($out, [
                    $q->quote_number,
                    $q->created_at?->format('d/m/Y H:i'),
                    $q->user?->name,
                    $q->origin_postal_code,
                    $q->destination_postal_code,
                    $q->weight,
                    $q->carrier,
                    number_format((float) $q->total, 2),
                    $q->status,
                ]);
            }
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }
}
