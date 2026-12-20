<?php

namespace App\Http\Controllers;

use App\Models\ExtraCharge;
use App\Models\Incident;
use App\Models\Pickup;
use App\Models\Shipment;
use App\Models\WalletRecharge;
use App\Models\WalletTransaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    protected array $types = [
        'shipments' => 'Envíos',
        'recharges' => 'Recargas',
        'transactions' => 'Movimientos',
        'extra-charges' => 'Cargos Extra',
        'pickups' => 'Recolecciones',
        'incidents' => 'Incidencias',
    ];

    public function index(Request $request)
    {
        $user = $request->user();
        $type = $request->input('report', 'shipments');
        if (! isset($this->types[$type])) {
            $type = 'shipments';
        }

        [$headings, $rows] = $this->data($type, $user, true);

        $csvRoutes = [
            'shipments' => 'wallet.reports.shipments',
            'recharges' => 'wallet.reports.recharges',
            'transactions' => 'wallet.reports.transactions',
            'extra-charges' => 'wallet.reports.extra-charges',
            'pickups' => 'wallet.reports.pickups',
            'incidents' => 'wallet.reports.incidents',
        ];

        return view('wallet.reports', [
            'reportType' => $type,
            'reportLabel' => $this->types[$type],
            'reportTypes' => $this->types,
            'headings' => $headings,
            'rows' => $rows,
            'csvRoute' => $csvRoutes[$type],
        ]);
    }

    public function shipments(Request $request): StreamedResponse
    {
        return $this->streamCsv('reporte_envios.csv', $this->headings('shipments'), function ($out, $user) {
            foreach ($this->rows('shipments', $user, false) as $s) {
                fputcsv($out, $s);
            }
        }, $request->user());
    }

    public function recharges(Request $request): StreamedResponse
    {
        return $this->streamCsv('reporte_recargas.csv', $this->headings('recharges'), function ($out, $user) {
            foreach ($this->rows('recharges', $user, false) as $r) {
                fputcsv($out, $r);
            }
        }, $request->user());
    }

    public function transactions(Request $request): StreamedResponse
    {
        return $this->streamCsv('reporte_movimientos.csv', $this->headings('transactions'), function ($out, $user) {
            foreach ($this->rows('transactions', $user, false) as $t) {
                fputcsv($out, $t);
            }
        }, $request->user());
    }

    public function extraCharges(Request $request): StreamedResponse
    {
        return $this->streamCsv('reporte_cargos_extras.csv', $this->headings('extra-charges'), function ($out, $user) {
            foreach ($this->rows('extra-charges', $user, false) as $c) {
                fputcsv($out, $c);
            }
        }, $request->user());
    }

    public function pickups(Request $request): StreamedResponse
    {
        return $this->streamCsv('reporte_recolecciones.csv', $this->headings('pickups'), function ($out, $user) {
            foreach ($this->rows('pickups', $user, false) as $p) {
                fputcsv($out, $p);
            }
        }, $request->user());
    }

    public function incidents(Request $request): StreamedResponse
    {
        return $this->streamCsv('reporte_incidencias.csv', $this->headings('incidents'), function ($out, $user) {
            foreach ($this->rows('incidents', $user, false) as $i) {
                fputcsv($out, $i);
            }
        }, $request->user());
    }

    public function export(Request $request, string $type, string $format)
    {
        $user = $request->user();
        if (! isset($this->types[$type])) {
            abort(404);
        }
        [$headings, $rows] = $this->data($type, $user, false);
        $rows = $rows->toArray();
        $filename = 'reporte_' . str_replace('-', '_', $type);

        if ($format === 'excel') {
            $export = new \App\Exports\ReportExport($headings, $rows);
            return Excel::download($export, $filename . '.xlsx');
        }

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('reports.pdf', [
                'title' => $this->types[$type],
                'headings' => $headings,
                'rows' => $rows,
            ]);
            return $pdf->download($filename . '.pdf');
        }

        abort(404);
    }

    protected function headings(string $type): array
    {
        return match ($type) {
            'shipments' => ['Tracking', 'Servicio', 'CP origen', 'CP destino', 'Peso', 'Precio', 'Estado', 'Fecha'],
            'recharges' => ['Orden', 'Método', 'Monto', 'Créditos', 'Referencia', 'Estado', 'Fecha'],
            'transactions' => ['Fecha', 'Tipo', 'Concepto', 'Monto', 'Saldo después'],
            'extra-charges' => ['Concepto', 'Envío', 'Monto', 'Estado', 'Fecha'],
            'pickups' => ['Fecha', 'Hora', 'Dirección', 'Paquetes', 'Estado', 'Tracking'],
            'incidents' => ['Folio', 'Tracking', 'Tipo', 'Descripción', 'Estado', 'Origen', 'Fecha'],
            default => [],
        };
    }

    protected function data(string $type, $user, bool $paginate)
    {
        $headings = $this->headings($type);

        $query = match ($type) {
            'shipments' => Shipment::where('user_id', $user->id)->orderByDesc('created_at'),
            'recharges' => WalletRecharge::whereHas('wallet', fn ($q) => $q->where('user_id', $user->id))->orderByDesc('created_at'),
            'transactions' => WalletTransaction::whereHas('wallet', fn ($q) => $q->where('user_id', $user->id))->orderByDesc('created_at'),
            'extra-charges' => ExtraCharge::where('user_id', $user->id)->orderByDesc('created_at'),
            'pickups' => Pickup::where('user_id', $user->id)->with('shipment')->orderByDesc('created_at'),
            'incidents' => Incident::where('user_id', $user->id)->orderByDesc('created_at'),
            default => null,
        };

        if ($paginate) {
            $items = $query->paginate(20)->withQueryString();
        } else {
            $items = $query->get();
        }

        $rows = $items->map(function ($r) use ($type) {
            return match ($type) {
                'shipments' => [
                    $r->tracking_number ?? $r->id,
                    $r->service_name,
                    $r->sender_postal_code,
                    $r->receiver_postal_code,
                    $r->weight,
                    $r->service_price,
                    $r->status,
                    optional($r->created_at)->format('Y-m-d H:i'),
                ],
                'recharges' => [
                    $r->recharge_number,
                    $r->method,
                    $r->amount,
                    $r->amount,
                    $r->reference,
                    $r->status,
                    optional($r->created_at)->format('Y-m-d H:i'),
                ],
                'transactions' => [
                    optional($r->created_at)->format('Y-m-d H:i'),
                    $r->type,
                    $r->concept,
                    $r->amount,
                    $r->balance_after,
                ],
                'extra-charges' => [
                    $r->concept,
                    $r->shipment_id,
                    $r->amount,
                    $r->status,
                    optional($r->created_at)->format('Y-m-d H:i'),
                ],
                'pickups' => [
                    optional($r->scheduled_date)->format('Y-m-d'),
                    $r->preferred_time ?: '—',
                    $r->address,
                    $r->packages,
                    $r->status,
                    $r->shipment?->tracking_number ?? $r->shipment_id,
                ],
                'incidents' => [
                    $r->folio,
                    $r->tracking_number,
                    $r->typeLabel(),
                    $r->description,
                    $r->statusLabel(),
                    $r->origin,
                    optional($r->created_at)->format('Y-m-d H:i'),
                ],
                default => [],
            };
        });

        if ($paginate) {
            // Preserve paginator
            $items->setCollection($rows);
            return [$headings, $items];
        }

        return [$headings, $rows];
    }

    protected function rows(string $type, $user, bool $paginate)
    {
        [, $rows] = $this->data($type, $user, $paginate);
        return $rows;
    }

    protected function streamCsv(string $filename, array $header, callable $writer, $user): StreamedResponse
    {
        $response = new StreamedResponse(function () use ($header, $writer, $user) {
            $out = fopen('php://output', 'w');
            fputcsv($out, $header);
            $writer($out, $user);
            fclose($out);
        }, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);

        return $response;
    }
}
