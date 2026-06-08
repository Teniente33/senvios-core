<?php

namespace App\Services;

use App\Models\Shipment;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;

class ShipmentWalletService
{
    public function __construct(
        protected WalletService $walletService
    ) {}

    public function chargeShipment(
        Wallet $wallet,
        Shipment $shipment,
        float $amount
    ): WalletTransaction {
        return DB::transaction(function () use (
            $wallet,
            $shipment,
            $amount
        ) {
            $reference = $shipment->shipment_number
                ?? $shipment->tracking_number
                ?? 'SHIPMENT-' . $shipment->id;

            $existingCharge = WalletTransaction::query()
                ->where('wallet_id', $wallet->id)
                ->where('type', 'shipment')
                ->where('direction', 'debit')
                ->where('reference', $reference)
                ->first();

            if ($existingCharge) {
                return $existingCharge;
            }

            return $this->walletService->debit(
                wallet: $wallet,
                amount: $amount,
                type: 'shipment',
                notes: 'Cobro por creación de envío',
                reference: $reference,
                method: 'wallet',
                metadata: [
                    'shipment_id' => $shipment->id,
                    'shipment_number' => $shipment->shipment_number ?? null,
                    'tracking_number' => $shipment->tracking_number ?? null,
                    'carrier' => $shipment->service_name ?? null,
                    'service_price' => $shipment->service_price ?? null,
                ]
            );
        });
    }
}
