<?php

namespace Websolutionfalcon\LaravelSimpleColdStorage\Contracts;

use Websolutionfalcon\LaravelSimpleColdStorage\DTOs\StorageKey;
use Websolutionfalcon\LaravelSimpleColdStorage\Exceptions\StorageNotFoundException;

interface ColdStorageInterface
{
    /**
     * Store data with the given storage key.
     *
     * @param  mixed  $data  The data to store
     * @param  StorageKey  $key  The storage key
     */
    public function store(mixed $data, StorageKey $key): void;

    /**
     * Retrieve data by storage key.
     *
     * @param  StorageKey  $key  The storage key
     * @return mixed The retrieved data
     *
     * @throws StorageNotFoundException
     */
    public function retrieve(StorageKey $key): mixed;

    /**
     * Delete data by storage key.
     *
     * @param  StorageKey  $key  The storage key
     * @return bool True if deleted, false if not found
     */
    public function delete(StorageKey $key): bool;

    /**
     * Check if data exists for the given storage key.
     *
     * @param  StorageKey  $key  The storage key
     * @return bool True if exists, false otherwise
     */
    public function exists(StorageKey $key): bool;
}
