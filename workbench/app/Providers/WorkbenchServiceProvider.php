<?php

namespace Workbench\App\Providers;

use Illuminate\Support\ServiceProvider;
use Workbench\App\Console\Commands\ArchiveOldMessages;
use Workbench\App\Console\Commands\RestoreArchivedMessages;

class WorkbenchServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                ArchiveOldMessages::class,
                RestoreArchivedMessages::class,
            ]);
        }
    }
}
