<?php

namespace App\Http\Controllers;

use App\Models\ExtraCharge;
use App\Models\Shipment;
use App\Models\WalletRecharge;
use App\Models\WalletTransaction;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function shipments(Request $request): StreamedResponse
    {
        $user = $request->user();

        return $this->streamCsv('reporte_envios.csv', ['Tracking', 'Servicio', 'CP origen', 'CP destino', 'Peso', 'Precio', 'Estado', 'Fecha'], function ($out) use ($user) {
            Shipment::where('user_id', $user->id)->orderByDesc('created_at')->chunk(200, function ($rows) use ($out) {
                foreach ($rows as $s) {
                    fputcsv($out, [
                        $s->tracking_number ?? $s->id,
                        $s->service_name,
                        $s->sender_postal_code,
                        $s->receiver_postal_code,
                        $s->weight,
                        $s->service_price,
                        $s->status,
                        optional($s->created_at)->format('Y-m-d H:i'),
                    ]);
                }
            });
        });
    }

    public function recharges(Request $request): StreamedResponse
    {
        $user = $request->user();
        $wallet = $user->wallet;

        return $this->streamCsv('reporte_recargas.csv', ['Orden', 'Método', 'Monto', 'Créditos', 'Referencia', 'Estado', 'Fecha'], function ($out) use ($wallet) {
            if (! $wallet) {
                return;
            }
            WalletRecharge::where('wallet_id', $wallet->id)->orderByDesc('created_at')->chunk(200, function ($rows) use ($out) {
                foreach ($rows as $r) {
                    fputcsv($out, [
                        $r->recharge_number,
                        $r->method,
                        $r->amount,
                        $r->amount,
                        $r->reference,
                        $r->status,
                        optional($r->created_at)->format('Y-m-d H:i'),
                    ]);
                }
            });
        });
    }

    public function transactions(Request $request): StreamedResponse
    {
        $user = $request->user();
        $wallet = $user->wallet;

        return $this->streamCsv('reporte_movimientos.csv', ['Fecha', 'Tipo', 'Concepto', 'Monto', 'Saldo después'], function ($out) use ($wallet) {
            if (! $wallet) {
                return;
            }
            WalletTransaction::where('wallet_id', $wallet->id)->orderByDesc('created_at')->chunk(200, function ($rows) use ($out) {
                foreach ($rows as $t) {
                    fputcsv($out, [
                        optional($t->created_at)->format('Y-m-d H:i'),
                        $t->type,
                        $t->concept,
                        $t->amount,
                        $t->balance_after,
                    ]);
                }
            });
        });
    }

    public function extraCharges(Request $request): StreamedResponse
    {
        $user = $request->user();

        return $this->streamCsv('reporte_cargos_extras.csv', ['Concepto', 'Envío', 'Monto', 'Estado', 'Fecha'], function ($out) use ($user) {
            ExtraCharge::where('user_id', $user->id)->orderByDesc('created_at')->chunk(200, function ($rows) use ($out) {
                foreach ($rows as $c) {
                    fputcsv($out, [
                        $c->concept,
                        $c->shipment_id,
                        $c->amount,
                        $c->status,
                        optional($c->created_at)->format('Y-m-d H:i'),
                    ]);
                }
            });
        });
    }

    protected function streamCsv(string $filename, array $header, callable $writer): StreamedResponse
    {
        $response = new StreamedResponse(function () use ($header, $writer) {
            $out = fopen('php://output', 'w');
            fputcsv($out, $header);
            $writer($out);
            fclose($out);
        }, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);

        return $response;
    }
}
