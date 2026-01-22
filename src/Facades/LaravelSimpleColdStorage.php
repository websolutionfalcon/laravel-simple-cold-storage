<?php

namespace Websolutionfalcon\LaravelSimpleColdStorage\Facades;

use Illuminate\Support\Facades\Facade;
use Websolutionfalcon\LaravelSimpleColdStorage\DTOs\StorageKey;

/**
 * @see \Websolutionfalcon\LaravelSimpleColdStorage\Contracts\ColdStorageInterface
 * @see \Websolutionfalcon\LaravelSimpleColdStorage\ColdStorage
 *
 * @method static void store(mixed $data, StorageKey $key)
 * @method static mixed retrieve(StorageKey $key)
 * @method static bool delete(StorageKey $key)
 * @method static bool exists(StorageKey $key)
 */
class LaravelSimpleColdStorage extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return 'laravel-simple-cold-storage';
    }
}
