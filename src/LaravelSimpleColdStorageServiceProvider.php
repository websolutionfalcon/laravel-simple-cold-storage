<?php

namespace Websolutionfalcon\LaravelSimpleColdStorage;

use Illuminate\Support\ServiceProvider;

class LaravelSimpleColdStorageServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     */
    public function boot()
    {
        if ($this->app->runningInConsole()) {
            // Publish config
            $this->publishes([
                __DIR__.'/../config/config.php' => config_path('laravel-simple-cold-storage.php'),
            ], 'config');

            // Publish migration
            if (!class_exists('CreateColdStorageTable')) {
                $this->publishes([
                    __DIR__.'/../database/migrations/create_cold_storage_table.php.stub' => database_path('migrations/'.date('Y_m_d_His', time()).'_create_cold_storage_table.php'),
                ], 'migrations');
            }
        }
    }

    /**
     * Register the application services.
     */
    public function register()
    {
        // Automatically apply the package configuration
        $this->mergeConfigFrom(__DIR__.'/../config/config.php', 'laravel-simple-cold-storage');

        // Register EncoderFactory as singleton
        $this->app->singleton(Factories\EncoderFactory::class, function ($app) {
            return new Factories\EncoderFactory();
        });

        // Register ColdStorageFactory as singleton
        $this->app->singleton(Factories\ColdStorageFactory::class, function ($app) {
            return new Factories\ColdStorageFactory(
                $app->make(Factories\EncoderFactory::class)
            );
        });

        // Register ColdStorageManager as singleton
        $this->app->singleton(ColdStorageManager::class, function ($app) {
            return new ColdStorageManager(
                $app->make(Factories\ColdStorageFactory::class),
                config('laravel-simple-cold-storage', [])
            );
        });

        // Bind manager to 'laravel-simple-cold-storage' for facade
        $this->app->singleton('laravel-simple-cold-storage', function ($app) {
            return $app->make(ColdStorageManager::class);
        });
    }
}
