<?php

return [
    'driver' => env('SETTINGS_DRIVER', 'database'),
    
    'database' => [
        'connection' => env('DB_CONNECTION', 'mysql'),
        'table' => 'settings_managers',
    ],
    
    'json' => [
        'path' => 'app/settings.json',
    ],
    
    'cache' => [
        'enabled' => true,
        'store' => env('CACHE_DRIVER', 'file'),
        'prefix' => 'settings',
    ],
];