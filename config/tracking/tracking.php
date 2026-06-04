<?php

return [

    'redis_prefix' => env(
        'TRACKING_REDIS_PREFIX',
        'tracking:'
    ),

    'events_limit' => env(
        'TRACKING_EVENTS_LIMIT',
        50
    ),

    'cache_minutes' => env(
        'TRACKING_CACHE_MINUTES',
        10
    ),

];
