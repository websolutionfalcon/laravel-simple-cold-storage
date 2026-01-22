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
    | Path Prefix
    |--------------------------------------------------------------------------
    |
    | The base path/prefix for all cold storage files within the disk.
    | Files will be stored at: {disk}/{prefix}/{type}/{identifier}.json
    |
    */

    'prefix' => env('COLD_STORAGE_PREFIX', 'cold-storage'),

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
