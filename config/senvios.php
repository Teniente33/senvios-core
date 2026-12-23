<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Senvios — Interruptores de producto
    |--------------------------------------------------------------------------
    | El skin "Senvios Business" está activado por defecto. Se puede
    | desactivar poniendo SENVIOS_BUSINESS_SKIN=false en el .env.
    */

    'features' => [
        'business_skin' => (bool) env('SENVIOS_BUSINESS_SKIN', true),
        'logistics' => (bool) env('SENVIOS_LOGISTICS', false),
    ],

    'skins' => [
        'classic' => 'Senvios Classic',
        'business' => 'Senvios Business',
        'corporativo' => 'Senvios Corporativo',
    ],

];
