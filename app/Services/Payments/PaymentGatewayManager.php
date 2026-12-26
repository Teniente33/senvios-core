<?php

namespace App\Services\Payments;

use App\Services\Payments\Contracts\PaymentGateway;
use RuntimeException;

/**
 * Elige la pasarela real según el método de recarga:
 * - SPEI / CoDi -> STP
 * - PayPal -> PayPal REST Checkout Orders v2
 * - Mercado Pago / OXXO / Tarjeta -> Mercado Pago (Checkout Pro y Payments API)
 * - Stripe -> Stripe Checkout (tarjeta hospedada)
 */
class PaymentGatewayManager
{
    public function __construct(
        protected StpGateway $stp,
        protected PayPalGateway $paypal,
        protected MercadoPagoGateway $mercadopago,
        protected StripeGateway $stripe
    ) {}

    public function forMethod(string $method): PaymentGateway
    {
        return match ($method) {
            'spei', 'codi' => $this->stp,
            'paypal' => $this->paypal,
            'mercadopago', 'oxxo', 'tarjeta' => $this->mercadopago,
            'stripe' => $this->stripe,
            default => throw new RuntimeException('Método de pago no soportado.'),
        };
    }
}
