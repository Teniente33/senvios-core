<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use App\Models\Quote;
use App\Models\Shipment;
use App\Support\LogisticsStatus;
use Carbon\Carbon;
use Illuminate\Http\Request;

class StatsController extends Controller
{
    public const RANGES = [
        'year' => 'Año',
        'semester' => 'Semestre',
        'bimester' => 'Bimestre',
        'month' => 'Mes',
        'week' => 'Semana',
    ];

    private const STATUS_COLORS = [
        'created' => '#94a3b8',
        'pickup_scheduled' => '#7c3aed',
        'picked_up' => '#8b5cf6',
        'in_transit' => '#2563eb',
        'out_for_delivery' => '#f59e0b',
        'delivered' => '#16a34a',
        'exception' => '#dc2626',
        'delivery_failed' => '#ef4444',
        'returned' => '#64748b',
        'cancelled' => '#475569',
        'unknown' => '#cbd5e1',
    ];

    private const CHART_COLORS = [
        '#2563eb', '#7c3aed', '#ec4899', '#f59e0b', '#16a34a',
        '#0ea5e9', '#ef4444', '#8b5cf6', '#14b8a6', '#f97316',
        '#64748b', '#dc2626',
    ];

    public function index(Request $request)
    {
        $user = $request->user();
        $isAdmin = $user->hasRole('super_admin');

        $shipmentsScope = fn () => $isAdmin ? Shipment::query() : Shipment::where('user_id', $user->id);
        $incidentsScope = fn () => $isAdmin ? Incident::query() : Incident::where('user_id', $user->id);
        $quotesScope = fn () => $isAdmin ? Quote::query() : Quote::where('user_id', $user->id);

        $convertedGlobal = (int) (clone $shipmentsScope())
            ->whereNotNull('quote_id')
            ->distinct()
            ->count('quote_id');

        $stats = [
            'shipments' => $shipmentsScope()->count(),
            'pending' => $shipmentsScope()->whereIn('status', ['pending', 'draft'])->count(),
            'in_transit' => $shipmentsScope()->where('status', 'in_transit')->count(),
            'delivered' => $shipmentsScope()->where('status', 'delivered')->count(),
            'quotes' => $quotesScope()->count(),
            'converted' => $convertedGlobal,
            'incidents' => $incidentsScope()->whereIn('status', ['open', 'in_progress'])->count(),
            'spent' => (float) $shipmentsScope()->sum('service_price'),
            'avg' => (float) $shipmentsScope()->avg('service_price'),
            'declared' => (float) $shipmentsScope()->sum('declared_value'),
        ];

        $range = (string) $request->query('range', 'year');
        if (! array_key_exists($range, self::RANGES)) {
            $range = 'year';
        }

        $now = now();
        switch ($range) {
            case 'semester':
                $unit = 'month';
                $count = 6;
                $start = $now->copy()->startOfMonth()->subMonths(5);
                break;
            case 'bimester':
                $unit = 'week';
                $count = 9;
                $start = $now->copy()->startOfWeek()->subWeeks(8);
                break;
            case 'month':
                $unit = 'day';
                $count = 30;
                $start = $now->copy()->startOfDay()->subDays(29);
                break;
            case 'week':
                $unit = 'day';
                $count = 7;
                $start = $now->copy()->startOfDay()->subDays(6);
                break;
            default:
                $unit = 'month';
                $count = 12;
                $start = $now->copy()->startOfMonth()->subMonths(11);
        }

        Carbon::setLocale('es');

        $keys = [];
        $labels = [];
        for ($i = 0; $i < $count; $i++) {
            $d = match ($unit) {
                'month' => $start->copy()->addMonths($i),
                'week' => $start->copy()->addWeeks($i),
                default => $start->copy()->addDays($i),
            };
            $keys[] = $this->bucketKey($d, $unit);
            $labels[] = $unit === 'month'
                ? $d->translatedFormat('M y')
                : $d->translatedFormat('d M');
        }
        $index = array_flip($keys);
        $zeros = array_fill(0, $count, 0);

        $ganancias = $zeros;
        $envios = $zeros;
        $entregados = $zeros;
        $incidencias = $zeros;
        $carrierCounts = [];
        $stateCounts = [];

        $shipments = $shipmentsScope()
            ->with('quote:id,carrier')
            ->where('created_at', '>=', $start)
            ->get([
                'id', 'created_at', 'service_price', 'status', 'quote_id', 'service_name',
                'receiver_state', 'receiver_country',
            ]);

        foreach ($shipments as $shipment) {
            $i = $index[$this->bucketKey($shipment->created_at, $unit)] ?? null;
            if ($i !== null) {
                $ganancias[$i] += (float) $shipment->service_price;
                $envios[$i]++;
            }
            $norm = LogisticsStatus::normalize($shipment->status);
            if ($norm === 'delivered' && $i !== null) {
                $entregados[$i]++;
            }

            $carrier = $this->carrierName($shipment);
            $carrierCounts[$carrier] = ($carrierCounts[$carrier] ?? 0) + 1;

            $state = $this->destinationState($shipment);
            $stateCounts[$state] = ($stateCounts[$state] ?? 0) + 1;
        }

        foreach ($incidentsScope()->where('created_at', '>=', $start)->get(['created_at']) as $incident) {
            $i = $index[$this->bucketKey($incident->created_at, $unit)] ?? null;
            if ($i !== null) {
                $incidencias[$i]++;
            }
        }

        $cotizaciones = $zeros;
        $convertidos = $zeros;
        $periodQuotes = $quotesScope()->where('created_at', '>=', $start)->get(['id', 'created_at']);
        $convertedIds = [];
        if ($periodQuotes->isNotEmpty()) {
            $convertedIds = (clone $shipmentsScope())
                ->whereIn('quote_id', $periodQuotes->pluck('id'))
                ->whereNotNull('quote_id')
                ->distinct()
                ->pluck('quote_id')
                ->flip()
                ->all();
        }
        foreach ($periodQuotes as $quote) {
            $i = $index[$this->bucketKey($quote->created_at, $unit)] ?? null;
            if ($i === null) {
                continue;
            }
            $cotizaciones[$i]++;
            if (isset($convertedIds[$quote->id])) {
                $convertidos[$i]++;
            }
        }

        arsort($carrierCounts);
        $carrierLabels = [];
        $carrierData = [];
        $carrierColors = [];
        $ci = 0;
        foreach ($carrierCounts as $carrier => $total) {
            $carrierLabels[] = $carrier;
            $carrierData[] = $total;
            $carrierColors[] = self::CHART_COLORS[$ci % count(self::CHART_COLORS)];
            $ci++;
        }

        arsort($stateCounts);
        $stateLabels = [];
        $stateData = [];
        $top = array_slice($stateCounts, 0, 10, true);
        $rest = array_sum(array_slice($stateCounts, 10, null, true));
        foreach ($top as $state => $total) {
            $stateLabels[] = $state;
            $stateData[] = $total;
        }
        if ($rest > 0) {
            $stateLabels[] = 'Otros estados';
            $stateData[] = $rest;
        }
        $stateColors = [];
        foreach ($stateLabels as $idx => $label) {
            $stateColors[] = $label === 'Otros estados'
                ? '#94a3b8'
                : self::CHART_COLORS[$idx % count(self::CHART_COLORS)];
        }

        $charts = [
            'labels' => $labels,
            'ganancias' => array_map(fn ($v) => round($v, 2), $ganancias),
            'envios' => $envios,
            'entregados' => $entregados,
            'incidencias' => $incidencias,
            'cotizaciones' => $cotizaciones,
            'convertidos' => $convertidos,
            'stateLabels' => $stateLabels,
            'stateData' => $stateData,
            'stateColors' => $stateColors,
            'carrierLabels' => $carrierLabels,
            'carrierData' => $carrierData,
            'carrierColors' => $carrierColors,
            'statusLabels' => [],
            'statusData' => [],
            'statusColors' => [],
        ];

        if ($request->expectsJson()) {
            return response()->json(['range' => $range, 'charts' => $charts]);
        }

        return view('stats.index', [
            'stats' => $stats,
            'charts' => $charts,
            'range' => $range,
            'ranges' => self::RANGES,
        ]);
    }

    private function carrierName(Shipment $shipment): string
    {
        $carrier = trim((string) optional($shipment->quote)->carrier);
        if ($carrier === '') {
            $parts = explode(' - ', (string) $shipment->service_name, 2);
            $carrier = trim($parts[0]);
        }

        return $carrier !== '' ? $carrier : 'Sin paquetería';
    }

    private function destinationState(Shipment $shipment): string
    {
        $country = strtoupper(trim((string) ($shipment->receiver_country ?: 'MX')));
        if (! in_array($country, ['', 'MX', 'MEX', 'MEXICO', 'MÉXICO'], true)) {
            return 'Internacional';
        }

        $state = trim((string) $shipment->receiver_state);

        return $state !== '' ? $state : 'Sin estado';
    }

    private function bucketKey(?Carbon $date, string $unit): string
    {
        $date = $date ?: now();

        return match ($unit) {
            'month' => $date->format('Y-m'),
            'week' => $date->format('o-W'),
            default => $date->format('Y-m-d'),
        };
    }
}
