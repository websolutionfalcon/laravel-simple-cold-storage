<?php

namespace Websolutionfalcon\LaravelSimpleColdStorage;

use Websolutionfalcon\LaravelSimpleColdStorage\Contracts\ColdStorageInterface;
use Websolutionfalcon\LaravelSimpleColdStorage\DTOs\StorageKey;
use Websolutionfalcon\LaravelSimpleColdStorage\Factories\ColdStorageFactory;

class ColdStorageManager
{
    protected ColdStorageInterface $storage;

    public function __construct(ColdStorageFactory $factory, array $config)
    {
        $this->storage = $factory->create('local', $config);
    }

    public function store(mixed $data, StorageKey $key): void
    {
        $this->storage->store($data, $key);
    }

    public function retrieve(StorageKey $key): mixed
    {
        return $this->storage->retrieve($key);
    }

    public function delete(StorageKey $key): bool
    {
        return $this->storage->delete($key);
    }

    public function exists(StorageKey $key): bool
    {
        return $this->storage->exists($key);
    }
}
