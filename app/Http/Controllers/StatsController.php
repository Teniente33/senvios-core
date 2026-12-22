<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use App\Models\Pickup;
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

    public function index(Request $request)
    {
        $user = $request->user();
        $isAdmin = $user->hasRole('super_admin');

        $shipmentsScope = fn () => $isAdmin ? Shipment::query() : Shipment::where('user_id', $user->id);
        $incidentsScope = fn () => $isAdmin ? Incident::query() : Incident::where('user_id', $user->id);
        $pickupsScope = fn () => $isAdmin ? Pickup::query() : Pickup::where('user_id', $user->id);
        $quotesScope = fn () => $isAdmin ? Quote::query() : Quote::where('user_id', $user->id);

        $stats = [
            'shipments' => $shipmentsScope()->count(),
            'pending' => $shipmentsScope()->whereIn('status', ['pending', 'draft'])->count(),
            'in_transit' => $shipmentsScope()->where('status', 'in_transit')->count(),
            'delivered' => $shipmentsScope()->where('status', 'delivered')->count(),
            'quotes' => $quotesScope()->count(),
            'pickups' => $pickupsScope()->count(),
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
        $statusCounts = [];

        $shipments = $shipmentsScope()
            ->where('created_at', '>=', $start)
            ->get(['created_at', 'service_price', 'status']);

        foreach ($shipments as $shipment) {
            $i = $index[$this->bucketKey($shipment->created_at, $unit)] ?? null;
            if ($i !== null) {
                $ganancias[$i] += (float) $shipment->service_price;
                $envios[$i]++;
            }
            $norm = LogisticsStatus::normalize($shipment->status);
            $statusCounts[$norm] = ($statusCounts[$norm] ?? 0) + 1;
            if ($norm === 'delivered' && $i !== null) {
                $entregados[$i]++;
            }
        }

        $recolecciones = $zeros;
        foreach ($pickupsScope()->where('created_at', '>=', $start)->get(['created_at']) as $pickup) {
            $i = $index[$this->bucketKey($pickup->created_at, $unit)] ?? null;
            if ($i !== null) {
                $recolecciones[$i]++;
            }
        }

        $cotizaciones = $zeros;
        foreach ($quotesScope()->where('created_at', '>=', $start)->get(['created_at']) as $quote) {
            $i = $index[$this->bucketKey($quote->created_at, $unit)] ?? null;
            if ($i !== null) {
                $cotizaciones[$i]++;
            }
        }

        arsort($statusCounts);
        $statusLabels = [];
        $statusData = [];
        $statusColors = [];
        foreach ($statusCounts as $status => $total) {
            $statusLabels[] = LogisticsStatus::label($status);
            $statusData[] = $total;
            $statusColors[] = self::STATUS_COLORS[$status] ?? '#cbd5e1';
        }

        $charts = [
            'labels' => $labels,
            'ganancias' => array_map(fn ($v) => round($v, 2), $ganancias),
            'envios' => $envios,
            'entregados' => $entregados,
            'recolecciones' => $recolecciones,
            'cotizaciones' => $cotizaciones,
            'statusLabels' => $statusLabels,
            'statusData' => $statusData,
            'statusColors' => $statusColors,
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
