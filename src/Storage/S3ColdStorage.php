<?php

namespace Websolutionfalcon\LaravelSimpleColdStorage\Storage;

use Illuminate\Support\Facades\Storage;
use Websolutionfalcon\LaravelSimpleColdStorage\Contracts\EncoderInterface;
use Websolutionfalcon\LaravelSimpleColdStorage\DTOs\StorageKey;
use Websolutionfalcon\LaravelSimpleColdStorage\Exceptions\StorageNotFoundException;

class S3ColdStorage extends AbstractColdStorage
{
    protected string $disk;
    protected string $prefix;

    public function __construct(EncoderInterface $encoder, array $config = [])
    {
        parent::__construct($encoder, $config);

        $this->disk = $config['disk'] ?? 's3';
        $this->prefix = $config['prefix'] ?? 'cold-storage';
    }

    protected function doStore(string $encoded, StorageKey $key): void
    {
        $path = $this->getS3Key($key);

        try {
            Storage::disk($this->disk)->put($path, $encoded);
        } catch (\Exception $e) {
            throw new \RuntimeException(
                "Failed to store data in S3: {$e->getMessage()}",
                0,
                $e
            );
        }
    }

    protected function doRetrieve(StorageKey $key): string
    {
        $path = $this->getS3Key($key);

        try {
            if (!Storage::disk($this->disk)->exists($path)) {
                throw new StorageNotFoundException(
                    "Storage not found for key: {$key->toString()}"
                );
            }

            return Storage::disk($this->disk)->get($path);
        } catch (StorageNotFoundException $e) {
            throw $e;
        } catch (\Exception $e) {
            throw new \RuntimeException(
                "Failed to retrieve data from S3: {$e->getMessage()}",
                0,
                $e
            );
        }
    }

    protected function doDelete(StorageKey $key): bool
    {
        $path = $this->getS3Key($key);

        try {
            if (!Storage::disk($this->disk)->exists($path)) {
                return false;
            }

            return Storage::disk($this->disk)->delete($path);
        } catch (\Exception $e) {
            throw new \RuntimeException(
                "Failed to delete data from S3: {$e->getMessage()}",
                0,
                $e
            );
        }
    }

    protected function doExists(StorageKey $key): bool
    {
        $path = $this->getS3Key($key);

        try {
            return Storage::disk($this->disk)->exists($path);
        } catch (\Exception $e) {
            return false;
        }
    }

    protected function getS3Key(StorageKey $key): string
    {
        $parts = [$this->prefix, $key->type, $key->identifier];

        if ($key->variant !== null) {
            $filename = $key->identifier . '.' . $key->variant . '.json';
        } else {
            $filename = $key->identifier . '.json';
        }

        return $this->prefix . '/' . $key->type . '/' . $filename;
    }
}
