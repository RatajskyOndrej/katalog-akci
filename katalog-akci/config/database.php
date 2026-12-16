<?php

return [
    // SQLite je soubor v projektu; není potřeba MySQL ani phpMyAdmin.
    'default' => env('DB_CONNECTION', 'sqlite'),
    'connections' => [
        'sqlite' => [
            'driver' => 'sqlite',
            'url' => env('DB_URL'),
            'database' => env('DB_DATABASE', database_path('database.sqlite')),
            'prefix' => '',
            'foreign_key_constraints' => true,
            // Při současné registraci databáze chvíli počká na uvolnění zámku.
            'busy_timeout' => 5000,
        ],
    ],
    'migrations' => [
        'table' => 'migrations',
        'update_date_on_publish' => true,
    ],
];
