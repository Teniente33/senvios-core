<?php

use App\Services\Carriers\Adapters\AfimexAdapter;
use App\Services\Carriers\Adapters\AmpmAdapter;
use App\Services\Carriers\Adapters\CarssaAdapter;
use App\Services\Carriers\Adapters\CoordiAdapter;
use App\Services\Carriers\Adapters\DhlAdapter;
use App\Services\Carriers\Adapters\EstafetaAdapter;
use App\Services\Carriers\Adapters\EstrellaBlancaAdapter;
use App\Services\Carriers\Adapters\FedexAdapter;
use App\Services\Carriers\Adapters\JytAdapter;
use App\Services\Carriers\Adapters\LalamoveAdapter;
use App\Services\Carriers\Adapters\NoventaMinutosAdapter;
use App\Services\Carriers\Adapters\PaqueteExpressAdapter;
use App\Services\Carriers\Adapters\PullmanAdapter;
use App\Services\Carriers\Adapters\PuntoPostAdapter;
use App\Services\Carriers\Adapters\SandexAdapter;
use App\Services\Carriers\Adapters\SenviosAdapter;
use App\Services\Carriers\Adapters\SkydropxAdapter;
use App\Services\Carriers\Adapters\TresGuerrasAdapter;
use App\Services\Carriers\Adapters\UpsAdapter;
use App\Services\Carriers\Adapters\YaslanAdapter;
use App\Services\Carriers\Adapters\ZrAdapter;

/*
|--------------------------------------------------------------------------
| Motor Universal de Integración de Paqueterías (Carrier Integration Engine)
|--------------------------------------------------------------------------
|
| El motor convive con el flujo actual. Por defecto está APAGADO
| (CARRIER_ENGINE_ENABLED=false) para no alterar producción hasta validar
| cada integración. Cuando se activa, CarrierManager delega en el motor.
|
| Para agregar un proveedor nuevo:
|   1. Crea un adaptador que implemente CarrierAdapterInterface
|      (o extiende AbstractAdapter / TariffProviderAdapter).
|   2. Agrega su entrada en 'providers' con su categoría y capacidades.
|   3. No se modifica el núcleo (CarrierManager, Engine, Factory).
|
*/

return [

    'engine' => [
        'enabled' => filter_var(env('CARRIER_ENGINE_ENABLED', false), FILTER_VALIDATE_BOOL),
        'quote_cache_ttl' => (int) env('CARRIER_QUOTE_CACHE_TTL', 300),
        'retry' => [
            'times' => (int) env('CARRIER_RETRY_TIMES', 3),
            'delay_ms' => (int) env('CARRIER_RETRY_DELAY_MS', 250),
        ],
        'queue' => env('CARRIER_QUEUE_CONNECTION'),
    ],

    'webhooks' => [
        'enabled' => filter_var(env('CARRIER_WEBHOOKS_ENABLED', false), FILTER_VALIDATE_BOOL),
        'secret' => env('CARRIER_WEBHOOK_SECRET'),
    ],

    /*
     * Catálogo de proveedores. 'enabled' controla el interruptor base; el
     * Superadmin puede desactivar o cambiar la prioridad desde /admin/carriers.
     * 'category': aggregator | direct | ground | own_logistics
     */
    'providers' => [

        'skydropx' => [
            'name' => 'SkydropX',
            'category' => 'aggregator',
            'adapter' => SkydropxAdapter::class,
            'enabled' => true,
            'priority' => 100,
        ],

        // Paqueterías directas
        'dhl' => ['name' => 'DHL', 'category' => 'direct', 'adapter' => DhlAdapter::class, 'enabled' => true, 'priority' => 100],
        'fedex' => ['name' => 'FedEx', 'category' => 'direct', 'adapter' => FedexAdapter::class, 'enabled' => true, 'priority' => 100],
        'ups' => ['name' => 'UPS', 'category' => 'direct', 'adapter' => UpsAdapter::class, 'enabled' => true, 'priority' => 100],
        'estafeta' => ['name' => 'Estafeta', 'category' => 'direct', 'adapter' => EstafetaAdapter::class, 'enabled' => true, 'priority' => 100],
        'paquete_express' => ['name' => 'Paquete Express', 'category' => 'direct', 'adapter' => PaqueteExpressAdapter::class, 'enabled' => true, 'priority' => 100],
        '99minutos' => ['name' => '99 minutos', 'category' => 'direct', 'adapter' => NoventaMinutosAdapter::class, 'enabled' => true, 'priority' => 100],
        'jyt' => ['name' => 'J&T Express', 'category' => 'direct', 'adapter' => JytAdapter::class, 'enabled' => true, 'priority' => 100],
        'carssa' => ['name' => 'Carssa', 'category' => 'direct', 'adapter' => CarssaAdapter::class, 'enabled' => true, 'priority' => 100],
        'ampm' => ['name' => 'ampm', 'category' => 'direct', 'adapter' => AmpmAdapter::class, 'enabled' => true, 'priority' => 100],
        'lalamove' => ['name' => 'Lalamove', 'category' => 'direct', 'adapter' => LalamoveAdapter::class, 'enabled' => true, 'priority' => 100],

        // Transporte terrestre
        'pullman' => ['name' => 'Pullman', 'category' => 'ground', 'adapter' => PullmanAdapter::class, 'enabled' => true, 'priority' => 100],
        'tres_guerras' => ['name' => 'Tres Guerras', 'category' => 'ground', 'adapter' => TresGuerrasAdapter::class, 'enabled' => true, 'priority' => 100],
        'afimex' => ['name' => 'Afimex', 'category' => 'ground', 'adapter' => AfimexAdapter::class, 'enabled' => true, 'priority' => 100],
        'coordi' => ['name' => 'Coordi', 'category' => 'ground', 'adapter' => CoordiAdapter::class, 'enabled' => true, 'priority' => 100],
        'estrella_blanca' => ['name' => 'Estrella Blanca', 'category' => 'ground', 'adapter' => EstrellaBlancaAdapter::class, 'enabled' => true, 'priority' => 100],
        'yaslan' => ['name' => 'Yaslan', 'category' => 'ground', 'adapter' => YaslanAdapter::class, 'enabled' => true, 'priority' => 100],
        'sandex' => ['name' => 'Sandex', 'category' => 'ground', 'adapter' => SandexAdapter::class, 'enabled' => true, 'priority' => 100],
        'punto_post' => ['name' => 'Punto Post', 'category' => 'ground', 'adapter' => PuntoPostAdapter::class, 'enabled' => true, 'priority' => 100],
        'zr_soluciones' => ['name' => 'ZR Soluciones', 'category' => 'ground', 'adapter' => ZrAdapter::class, 'enabled' => true, 'priority' => 100],

        // Logística propia
        'senvios' => ['name' => 'Senvios', 'category' => 'own_logistics', 'adapter' => SenviosAdapter::class, 'enabled' => true, 'priority' => 100],
    ],

];
