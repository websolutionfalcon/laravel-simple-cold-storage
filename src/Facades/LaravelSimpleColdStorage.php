<?php

namespace Websolutionfalcon\LaravelSimpleColdStorage\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \Websolutionfalcon\LaravelSimpleColdStorage\Contracts\ColdStorageInterface
 * @see \Websolutionfalcon\LaravelSimpleColdStorage\ColdStorage
 *
 * @method static void store(mixed $data, \Websolutionfalcon\LaravelSimpleColdStorage\DTOs\StorageKey $key)
 * @method static mixed retrieve(\Websolutionfalcon\LaravelSimpleColdStorage\DTOs\StorageKey $key)
 * @method static bool delete(\Websolutionfalcon\LaravelSimpleColdStorage\DTOs\StorageKey $key)
 * @method static bool exists(\Websolutionfalcon\LaravelSimpleColdStorage\DTOs\StorageKey $key)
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
