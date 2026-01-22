<?php

namespace Websolutionfalcon\LaravelSimpleColdStorage;

use Websolutionfalcon\LaravelSimpleColdStorage\Contracts\ColdStorageInterface;
use Websolutionfalcon\LaravelSimpleColdStorage\DTOs\StorageKey;
use Websolutionfalcon\LaravelSimpleColdStorage\Factories\ColdStorageFactory;

class ColdStorageManager
{
    protected array $storages = [];

    protected string $defaultStorage;

    protected array $config;

    public function __construct(
        protected ColdStorageFactory $factory,
        array $config
    ) {
        $this->config = $config;
        $this->defaultStorage = $config['default'] ?? 'mysql';
    }

    public function store(mixed $data, StorageKey $key, ?string $storage = null): void
    {
        $this->getStorage($storage)->store($data, $key);
    }

    public function retrieve(StorageKey $key, ?string $storage = null): mixed
    {
        return $this->getStorage($storage)->retrieve($key);
    }

    public function delete(StorageKey $key, ?string $storage = null): bool
    {
        return $this->getStorage($storage)->delete($key);
    }

    public function exists(StorageKey $key, ?string $storage = null): bool
    {
        return $this->getStorage($storage)->exists($key);
    }

    public function getStorage(?string $name = null): ColdStorageInterface
    {
        $name = $name ?? $this->defaultStorage;

        if (! isset($this->storages[$name])) {
            $this->storages[$name] = $this->createStorage($name);
        }

        return $this->storages[$name];
    }

    protected function createStorage(string $name): ColdStorageInterface
    {
        if (! isset($this->config['storages'][$name])) {
            throw new \InvalidArgumentException("Storage configuration not found: {$name}");
        }

        $config = $this->config['storages'][$name];
        $driver = $config['driver'] ?? $name;

        return $this->factory->create($driver, $config);
    }
}
