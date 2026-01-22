<?php

namespace Websolutionfalcon\LaravelSimpleColdStorage;

use Websolutionfalcon\LaravelSimpleColdStorage\Contracts\ColdStorageInterface;
use Websolutionfalcon\LaravelSimpleColdStorage\Contracts\EncoderInterface;
use Websolutionfalcon\LaravelSimpleColdStorage\DTOs\StorageKey;

class ColdStorage implements ColdStorageInterface
{
    public function __construct(
        protected EncoderInterface $encoder,
        protected string $basePath
    ) {}

    public function store(mixed $data, StorageKey $key): void
    {
        $encoded = $this->encoder->encode($data);
        $filePath = $this->getFilePath($key);
        $directory = dirname($filePath);

        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        // Atomic write
        $tempPath = $filePath.'.tmp.'.uniqid();
        file_put_contents($tempPath, $encoded);
        rename($tempPath, $filePath);
    }

    public function retrieve(StorageKey $key): mixed
    {
        $filePath = $this->getFilePath($key);

        if (! file_exists($filePath)) {
            throw new Exceptions\StorageNotFoundException(
                "Storage not found for key: {$key->toString()}"
            );
        }

        $encoded = file_get_contents($filePath);

        return $this->encoder->decode($encoded);
    }

    public function delete(StorageKey $key): bool
    {
        $filePath = $this->getFilePath($key);

        if (! file_exists($filePath)) {
            return false;
        }

        return unlink($filePath);
    }

    public function exists(StorageKey $key): bool
    {
        return file_exists($this->getFilePath($key));
    }

    protected function getFilePath(StorageKey $key): string
    {
        $filename = $key->identifier;

        if ($key->variant !== null) {
            $filename .= '.'.$key->variant;
        }

        $filename .= '.json';

        return $this->basePath.DIRECTORY_SEPARATOR.$key->type.DIRECTORY_SEPARATOR.$filename;
    }
}
