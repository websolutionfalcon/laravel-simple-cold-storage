<?php

namespace Websolutionfalcon\LaravelSimpleColdStorage\Storage;

use Illuminate\Support\Facades\DB;
use Websolutionfalcon\LaravelSimpleColdStorage\Contracts\EncoderInterface;
use Websolutionfalcon\LaravelSimpleColdStorage\DTOs\StorageKey;
use Websolutionfalcon\LaravelSimpleColdStorage\Exceptions\StorageNotFoundException;

class MySqlColdStorage extends AbstractColdStorage
{
    protected string $table;

    protected ?string $connection;

    public function __construct(EncoderInterface $encoder, array $config = [])
    {
        parent::__construct($encoder, $config);

        $this->table = $config['table'] ?? 'cold_storage';
        $this->connection = $config['connection'] ?? null;
    }

    protected function doStore(string $encoded, StorageKey $key): void
    {
        $this->getConnection()->table($this->table)->updateOrInsert(
            [
                'type' => $key->type,
                'identifier' => $key->identifier,
                'variant' => $key->variant,
            ],
            [
                'data' => $encoded,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }

    protected function doRetrieve(StorageKey $key): string
    {
        $record = $this->getConnection()
            ->table($this->table)
            ->where('type', $key->type)
            ->where('identifier', $key->identifier)
            ->where('variant', $key->variant)
            ->first();

        if (! $record) {
            throw new StorageNotFoundException(
                "Storage not found for key: {$key->toString()}"
            );
        }

        return $record->data;
    }

    protected function doDelete(StorageKey $key): bool
    {
        $deleted = $this->getConnection()
            ->table($this->table)
            ->where('type', $key->type)
            ->where('identifier', $key->identifier)
            ->where('variant', $key->variant)
            ->delete();

        return $deleted > 0;
    }

    protected function doExists(StorageKey $key): bool
    {
        return $this->getConnection()
            ->table($this->table)
            ->where('type', $key->type)
            ->where('identifier', $key->identifier)
            ->where('variant', $key->variant)
            ->exists();
    }

    protected function getConnection()
    {
        return $this->connection ? DB::connection($this->connection) : DB::connection();
    }
}
