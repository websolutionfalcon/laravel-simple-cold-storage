<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Storage Disk
    |--------------------------------------------------------------------------
    |
    | The Laravel filesystem disk to use for cold storage. This can be any
    | disk configured in config/filesystems.php (local, s3, ftp, etc.)
    |
    */

    'disk' => env('COLD_STORAGE_DISK', 'local'),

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
    | Encoder Implementation
    |--------------------------------------------------------------------------
    |
    | The encoder implementation class. Swap this to use your own custom
    | encoder. Must implement EncoderInterface.
    |
    */

    'encoder' => \Websolutionfalcon\LaravelSimpleColdStorage\Encoders\JsonEncoder::class,
];
