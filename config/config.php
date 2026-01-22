<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Base Path
    |--------------------------------------------------------------------------
    |
    | The base directory where cold storage files will be stored.
    |
    */

    'base_path' => env('COLD_STORAGE_PATH', storage_path('cold-storage')),

    /*
    |--------------------------------------------------------------------------
    | Storage Implementation
    |--------------------------------------------------------------------------
    |
    | The storage implementation class to use. You can create your own
    | implementation by implementing ColdStorageInterface and specifying
    | the fully qualified class name here.
    |
    | Default: \Websolutionfalcon\LaravelSimpleColdStorage\ColdStorage::class
    |
    */

    'storage' => \Websolutionfalcon\LaravelSimpleColdStorage\ColdStorage::class,

    /*
    |--------------------------------------------------------------------------
    | Encoder Implementation
    |--------------------------------------------------------------------------
    |
    | The encoder implementation class to use. You can create your own
    | encoder by implementing EncoderInterface and specifying the fully
    | qualified class name here.
    |
    | Default: \Websolutionfalcon\LaravelSimpleColdStorage\Encoders\JsonEncoder::class
    |
    */

    'encoder' => \Websolutionfalcon\LaravelSimpleColdStorage\Encoders\JsonEncoder::class,
];
