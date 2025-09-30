<?php

return [
    'default' => env('DB_CONNECTION', 'sqlite'),
    'connections' => [
        'sqlite' => [
            'driver' => 'sqlite',
            'database' => database_path('database.sqlite'),
            'prefix' => '',
            'foreign_key_constraints' => true,
        ],
        'mongodb' => [
            'driver' => 'mongodb',
            'dsn' => env('MONGODB_URL', 'mongodb://localhost:27017/formbuilder'),
            'database' => env('DB_DATABASE', 'formbuilder'),
        ],
    ],
    'migrations' => 'migrations',
];