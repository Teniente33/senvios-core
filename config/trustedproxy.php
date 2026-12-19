<?php

/*
|--------------------------------------------------------------------------
| Trusted Proxies
|--------------------------------------------------------------------------
|
| IPs o rangos CIDR de los proxies de confianza, separados por coma en la
| variable TRUSTED_PROXIES (por ejemplo 10.0.0.0/8,192.168.1.1).
| Por defecto está vacío: no se confía en ningún proxy, así que las cabeceras
| X-Forwarded-* no pueden falsificar el host ni el HTTPS. Nunca se acepta '*'.
|
*/

$proxies = array_values(array_filter(
    array_map('trim', explode(',', (string) env('TRUSTED_PROXIES', ''))),
    fn (string $proxy) => $proxy !== '' && $proxy !== '*' && $proxy !== '**'
));

return [

    'proxies' => $proxies,

];
