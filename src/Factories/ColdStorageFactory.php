<?php

namespace Websolutionfalcon\LaravelSimpleColdStorage\Factories;

use Websolutionfalcon\LaravelSimpleColdStorage\Contracts\ColdStorageInterface;
use Websolutionfalcon\LaravelSimpleColdStorage\Storage\MySqlColdStorage;
use Websolutionfalcon\LaravelSimpleColdStorage\Storage\LocalFileSystemColdStorage;
use Websolutionfalcon\LaravelSimpleColdStorage\Storage\S3ColdStorage;

class ColdStorageFactory
{
    public function __construct(
        protected EncoderFactory $encoderFactory
    ) {
    }

    public function create(string $driver, array $config): ColdStorageInterface
    {
        $encoderType = $config['encoder'] ?? 'json';
        $encoder = $this->encoderFactory->create($encoderType);

        return match ($driver) {
            'mysql' => new MySqlColdStorage($encoder, $config),
            'local' => new LocalFileSystemColdStorage($encoder, $config),
            's3' => new S3ColdStorage($encoder, $config),
            default => throw new \InvalidArgumentException("Unsupported storage driver: {$driver}"),
        };
    }
}
