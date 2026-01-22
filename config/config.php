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
    | Encoder
    |--------------------------------------------------------------------------
    |
    | The encoder to use for serializing data. Currently only 'json' is supported.
    |
    */

    'encoder' => 'json',
];
