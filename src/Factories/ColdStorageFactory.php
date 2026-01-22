<?php

namespace Websolutionfalcon\LaravelSimpleColdStorage\Factories;

use Websolutionfalcon\LaravelSimpleColdStorage\Contracts\ColdStorageInterface;
use Websolutionfalcon\LaravelSimpleColdStorage\Storage\LocalFileSystemColdStorage;

class ColdStorageFactory
{
    public function __construct(
        protected EncoderFactory $encoderFactory
    ) {}

    public function create(string $driver, array $config): ColdStorageInterface
    {
        $encoderType = $config['encoder'] ?? 'json';
        $encoder = $this->encoderFactory->create($encoderType);

        return match ($driver) {
            'local' => new LocalFileSystemColdStorage($encoder, $config),
            default => throw new \InvalidArgumentException("Unsupported storage driver: {$driver}"),
        };
    }
}
