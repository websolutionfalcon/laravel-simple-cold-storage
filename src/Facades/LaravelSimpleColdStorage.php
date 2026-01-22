<?php

namespace Websolutionfalcon\LaravelSimpleColdStorage\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \Websolutionfalcon\LaravelSimpleColdStorage\ColdStorageManager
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
