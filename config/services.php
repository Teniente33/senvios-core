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
        'payment_ttl_days' => (int) env('STP_PAYMENT_TTL_DAYS', 3),
        'min_recharge' => (float) env('STP_MIN_RECHARGE', 100),
        'max_recharge' => (float) env('STP_MAX_RECHARGE', 100000),
    ],

];
