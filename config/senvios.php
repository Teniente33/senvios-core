<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Senvios — Interruptores de producto
    |--------------------------------------------------------------------------
    | El skin "Senvios Business" está desactivado por defecto. Con el flag en
    | false, todas las pantallas (y la resolución de preferencias) devuelven
    | el skin "Senvios Classic" sin cargar estilos ni scripts adicionales.
    */

    'features' => [
        'business_skin' => (bool) env('SENVIOS_BUSINESS_SKIN', false),
    ],

    'skins' => [
        'classic' => 'Senvios Classic',
        'business' => 'Senvios Business',
    ],

];
