<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | STP (Sistema de Transferencias y Pagos) - Recargas de saldo
    |--------------------------------------------------------------------------
    |
    | El cliente carga saldo prepago por SPEI (transferencia a cuenta STP con
    | referencia), transferencia bancaria o CoDi. STP avisa el abono por webhook
    | y se acredita el saldo en la cartera del cliente.
    | En modo "sandbox" se usa una CLABE de prueba y se puede simular el pago.
    |
    */

    'stp' => [
        'mode' => env('STP_MODE', 'sandbox'),
        'clabe' => env('STP_CLABE'),
        'company' => env('STP_COMPANY'),
        'private_key' => env('STP_PRIVATE_KEY'),
        'webhook_secret' => env('STP_WEBHOOK_SECRET'),
        'base_url' => env('STP_BASE_URL'),
        'create_order_url' => env('STP_CREATE_ORDER_URL'),
        'codi_url' => env('STP_CODI_URL'),
        'sandbox_clabe' => env('STP_SANDBOX_CLABE', '646180111812345678'),
        'create_account_url' => env('STP_CREATE_ACCOUNT_URL'),
        'beneficiary' => env('STP_BENEFICIARY', 'Shipkraken SAPI DE CV'),
        'beneficiary_rfc' => env('STP_BENEFICIARY_RFC', 'SHI171108R23'),
        'payment_ttl_days' => (int) env('STP_PAYMENT_TTL_DAYS', 3),
        'min_recharge' => (float) env('STP_MIN_RECHARGE', 100),
        'max_recharge' => (float) env('STP_MAX_RECHARGE', 100000),
        'oxxo_fee_rate' => (float) env('OXXO_FEE_RATE', 4.52),
        'mercadopago_fee_rate' => (float) env('MERCADOPAGO_FEE_RATE', 2.55),
        'card_fee_rate' => (float) env('CARD_FEE_RATE', 2.55),
        'paypal_fee_rate' => (float) env('PAYPAL_FEE_RATE', 3.02),
        'paypal_fee_fixed' => (float) env('PAYPAL_FEE_FIXED', 4.64),
        'paypal_min' => (float) env('PAYPAL_MIN_RECHARGE', 10),
        'stripe_fee_rate' => (float) env('STRIPE_FEE_RATE', 3.6),
        'stripe_fee_fixed' => (float) env('STRIPE_FEE_FIXED', 3.00),
        'card_min' => (float) env('CARD_MIN_RECHARGE', 10),
    ],


    /*
    |--------------------------------------------------------------------------
    | PayPal (recargas de saldo con PayPal Checkout Orders v2)
    |--------------------------------------------------------------------------
    */

    'paypal' => [
        'mode' => env('PAYPAL_MODE', 'sandbox'),
        'client_id' => env('PAYPAL_CLIENT_ID'),
        'client_secret' => env('PAYPAL_CLIENT_SECRET'),
        'webhook_id' => env('PAYPAL_WEBHOOK_ID'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Mercado Pago (Mercado Pago, OXXO Pay y Tarjetas)
    |--------------------------------------------------------------------------
    */

    'mercadopago' => [
        'mode' => env('MERCADOPAGO_MODE', 'sandbox'),
        'access_token' => env('MERCADOPAGO_ACCESS_TOKEN'),
        'public_key' => env('MERCADOPAGO_PUBLIC_KEY'),
        'webhook_secret' => env('MERCADOPAGO_WEBHOOK_SECRET'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Stripe (recargas con tarjeta mediante Stripe Checkout)
    |--------------------------------------------------------------------------
    */

    'stripe' => [
        'mode' => env('STRIPE_MODE', 'test'),
        'secret' => env('STRIPE_SECRET_KEY'),
        'publishable' => env('STRIPE_PUBLISHABLE_KEY'),
        'webhook_secret' => env('STRIPE_WEBHOOK_SECRET'),
        'base_url' => env('STRIPE_BASE_URL', 'https://api.stripe.com'),
    ],

    /*
    |--------------------------------------------------------------------------
    | SkydropX (cotizaciones, envíos y rastreo)
    |--------------------------------------------------------------------------
    |
    | Modo "sandbox" usa https://sb-pro.skydropx.com/api/v1; "production" usa
    | https://api-pro.skydropx.com/api/v1. Las credenciales también pueden
    | capturarse en la cuenta SkydropX del administrador (api_key con formato
    | "client_id:client_secret" o JSON).
    |
    */

    'skydropx' => [
        'mode' => env('SKYDROPX_MODE', 'sandbox'),
        'base_url' => env('SKYDROPX_BASE_URL'),
        'client_id' => env('SKYDROPX_CLIENT_ID'),
        'client_secret' => env('SKYDROPX_CLIENT_SECRET'),
        'timeout' => (int) env('SKYDROPX_TIMEOUT', 20),
        'poll_attempts' => (int) env('SKYDROPX_POLL_ATTEMPTS', 30),
        'poll_delay_ms' => (int) env('SKYDROPX_POLL_DELAY_MS', 1000),
        'shipment_poll_attempts' => (int) env('SKYDROPX_SHIPMENT_POLL_ATTEMPTS', 6),
        'shipment_poll_delay_ms' => (int) env('SKYDROPX_SHIPMENT_POLL_DELAY_MS', 400),
        'fallback_email' => env('SKYDROPX_FALLBACK_EMAIL', 'envios@senvios.com'),
        'label_source' => env('SKYDROPX_LABEL_SOURCE', 'Skydropx'),
        'consignment_note' => env('SKYDROPX_CONSIGNMENT_NOTE', '53102400'),
        'package_type' => env('SKYDROPX_PACKAGE_TYPE', '4G'),
        'tracking_carrier' => env('SKYDROPX_TRACKING_CARRIER', 'skydropx'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Código postal (SEPOMEX / Zippopotam)
    |--------------------------------------------------------------------------
    */

    'postal' => [
        'sepomex_url' => env('SEPOMEX_API_URL', 'https://sepomex.kurenn.dev/api/v1/zip_codes'),
        'zippopotam_url' => env('ZIPPOPOTAM_API_URL', 'https://api.zippopotam.us'),
        'timeout' => (int) env('POSTAL_API_TIMEOUT', 8),
    ],

    /*
    |--------------------------------------------------------------------------
    | Código HS (Harmonized System)
    |--------------------------------------------------------------------------
    */

    'hs_code' => [
        'base_url' => env('HS_CODE_API_URL', 'https://tariffcodecheck.com/api'),
        'timeout' => (int) env('HS_CODE_API_TIMEOUT', 8),
    ],

];
