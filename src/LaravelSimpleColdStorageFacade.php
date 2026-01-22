<?php

namespace Websolutionfalcon\LaravelSimpleColdStorage;

use Illuminate\Support\Facades\Facade;

/**
 * @see \Websolutionfalcon\LaravelSimpleColdStorage\Skeleton\SkeletonClass
 */
class LaravelSimpleColdStorageFacade extends Facade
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
