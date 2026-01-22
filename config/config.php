<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Storage Implementation
    |--------------------------------------------------------------------------
    |
    | The storage implementation class. Swap this to use your own custom
    | storage implementation. Must implement ColdStorageInterface.
    |
    */

    'storage' => \Websolutionfalcon\LaravelSimpleColdStorage\ColdStorage::class,

    /*
    |--------------------------------------------------------------------------
    | Storage Settings
    |--------------------------------------------------------------------------
    |
    | Settings passed to the storage implementation. Each implementation
    | can define its own required settings via the fromSettings() method.
    |
    */

    'settings' => [
        'disk' => env('COLD_STORAGE_DISK', 'local'),
        'prefix' => env('COLD_STORAGE_PREFIX', 'cold-storage'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Encoder Implementation
    |--------------------------------------------------------------------------
    |
    | The encoder implementation class. Swap this to use your own custom
    | encoder. Must implement EncoderInterface.
    |
    */

    'encoder' => \Websolutionfalcon\LaravelSimpleColdStorage\Encoders\JsonEncoder::class,
];
