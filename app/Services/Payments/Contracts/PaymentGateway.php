<?php

namespace App\Services\Payments\Contracts;

use App\Models\WalletRecharge;
use Illuminate\Http\Request;

interface PaymentGateway
{
    /**
     * Crea la orden de cobro de una recarga (SPEI o CoDi) y guarda en la
     * recarga los datos que el cliente necesita para pagar (CLABE, referencia,
     * vigencia y datos CoDi si aplica).
     */
    public function createCharge(WalletRecharge $recharge, string $method): void;

    /**
     * Valida la firma o el secreto del aviso de pago.
     */
    public function verifyWebhook(Request $request): bool;

    /**
     * Lee el aviso de pago y devuelve: reference, status, amount, raw.
     */
    public function parseWebhook(Request $request): ?array;
}
