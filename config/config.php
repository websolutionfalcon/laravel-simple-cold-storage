<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default Storage
    |--------------------------------------------------------------------------
    |
    | The default storage backend to use when no specific storage is specified.
    |
    */

    'default' => env('COLD_STORAGE_DEFAULT', 'mysql'),

    /*
    |--------------------------------------------------------------------------
    | Storage Backends
    |--------------------------------------------------------------------------
    |
    | Define your cold storage backends. Each backend can use a different
    | driver (mysql, local, s3) and encoder (json).
    |
    */

    'storages' => [
        'mysql' => [
            'driver' => 'mysql',
            'encoder' => 'json',
            'table' => env('COLD_STORAGE_TABLE', 'cold_storage'),
            'connection' => env('COLD_STORAGE_CONNECTION', null),
        ],

        'local' => [
            'driver' => 'local',
            'encoder' => 'json',
            'base_path' => env('COLD_STORAGE_PATH', storage_path('cold-storage')),
        ],

        's3' => [
            'driver' => 's3',
            'encoder' => 'json',
            'disk' => env('COLD_STORAGE_S3_DISK', 's3'),
            'bucket' => env('COLD_STORAGE_S3_BUCKET'),
            'prefix' => env('COLD_STORAGE_S3_PREFIX', 'cold-storage'),
        ],
    ],
];
