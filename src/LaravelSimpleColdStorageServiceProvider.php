<?php

namespace Websolutionfalcon\LaravelSimpleColdStorage;

use Illuminate\Support\ServiceProvider;
use Websolutionfalcon\LaravelSimpleColdStorage\Contracts\ColdStorageInterface;
use Websolutionfalcon\LaravelSimpleColdStorage\Contracts\EncoderInterface;

class LaravelSimpleColdStorageServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/config.php' => config_path('laravel-simple-cold-storage.php'),
            ], 'config');
        }
    }

    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/config.php', 'laravel-simple-cold-storage');

        // Bind encoder from config
        $this->app->singleton(EncoderInterface::class, function ($app) {
            $encoderClass = config('laravel-simple-cold-storage.encoder');

            return new $encoderClass;
        });

        // Bind storage from config
        $this->app->singleton(ColdStorageInterface::class, function ($app) {
            $storageClass = config('laravel-simple-cold-storage.storage');
            $encoder = $app->make(EncoderInterface::class);
            $disk = config('laravel-simple-cold-storage.disk');
            $prefix = config('laravel-simple-cold-storage.prefix');

            return new $storageClass($encoder, $disk, $prefix);
        });

        // Bind facade accessor
        $this->app->singleton('laravel-simple-cold-storage', function ($app) {
            return $app->make(ColdStorageInterface::class);
        });
    }
}
