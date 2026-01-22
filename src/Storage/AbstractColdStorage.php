<?php

namespace Websolutionfalcon\LaravelSimpleColdStorage\Storage;

use Websolutionfalcon\LaravelSimpleColdStorage\Contracts\ColdStorageInterface;
use Websolutionfalcon\LaravelSimpleColdStorage\Contracts\EncoderInterface;
use Websolutionfalcon\LaravelSimpleColdStorage\DTOs\StorageKey;

abstract class AbstractColdStorage implements ColdStorageInterface
{
    protected EncoderInterface $encoder;

    protected array $config;

    public function __construct(EncoderInterface $encoder, array $config = [])
    {
        $this->encoder = $encoder;
        $this->config = $config;
    }

    public function store(mixed $data, StorageKey $key): void
    {
        $encoded = $this->encoder->encode($data);
        $this->doStore($encoded, $key);
    }

    public function retrieve(StorageKey $key): mixed
    {
        $encoded = $this->doRetrieve($key);

        return $this->encoder->decode($encoded);
    }

    public function delete(StorageKey $key): bool
    {
        return $this->doDelete($key);
    }

    public function exists(StorageKey $key): bool
    {
        return $this->doExists($key);
    }

    abstract protected function doStore(string $encoded, StorageKey $key): void;

    abstract protected function doRetrieve(StorageKey $key): string;

    abstract protected function doDelete(StorageKey $key): bool;

    abstract protected function doExists(StorageKey $key): bool;
}
