<?php

namespace Websolutionfalcon\LaravelSimpleColdStorage\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use Websolutionfalcon\LaravelSimpleColdStorage\LaravelSimpleColdStorageServiceProvider;

class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        parent::setUp();

        // Load .env file if it exists
        if (file_exists(__DIR__ . '/../.env')) {
            $dotenv = \Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
            $dotenv->safeLoad();
        }
    }

    protected function getPackageProviders($app)
    {
        return [
            LaravelSimpleColdStorageServiceProvider::class,
        ];
    }

    protected function getEnvironmentSetUp($app)
    {
        // Setup default database to use sqlite :memory:
        $app['config']->set('database.default', 'testing');
        $app['config']->set('database.connections.testing', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);

        // Configure S3-compatible storage (DigitalOcean Spaces)
        $app['config']->set('filesystems.disks.spaces', [
            'driver' => 's3',
            'key' => env('DO_SPACES_KEY'),
            'secret' => env('DO_SPACES_SECRET'),
            'region' => env('DO_SPACES_REGION', 'nyc3'),
            'bucket' => env('DO_SPACES_BUCKET'),
            'endpoint' => env('DO_SPACES_ENDPOINT'),
            'use_path_style_endpoint' => false,
        ]);
    }
}
