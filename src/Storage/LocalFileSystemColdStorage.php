<?php

namespace Websolutionfalcon\LaravelSimpleColdStorage\Storage;

use Websolutionfalcon\LaravelSimpleColdStorage\Contracts\EncoderInterface;
use Websolutionfalcon\LaravelSimpleColdStorage\DTOs\StorageKey;
use Websolutionfalcon\LaravelSimpleColdStorage\Exceptions\StorageNotFoundException;

class LocalFileSystemColdStorage extends AbstractColdStorage
{
    protected string $basePath;

    public function __construct(EncoderInterface $encoder, array $config = [])
    {
        parent::__construct($encoder, $config);

        $this->basePath = $config['base_path'] ?? storage_path('cold-storage');
    }

    protected function doStore(string $encoded, StorageKey $key): void
    {
        $filePath = $this->getFilePath($key);
        $directory = dirname($filePath);

        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        // Atomic write using temporary file + rename
        $tempPath = $filePath . '.tmp.' . uniqid();
        file_put_contents($tempPath, $encoded);
        rename($tempPath, $filePath);
    }

    protected function doRetrieve(StorageKey $key): string
    {
        $filePath = $this->getFilePath($key);

        if (!file_exists($filePath)) {
            throw new StorageNotFoundException(
                "Storage not found for key: {$key->toString()}"
            );
        }

        return file_get_contents($filePath);
    }

    protected function doDelete(StorageKey $key): bool
    {
        $filePath = $this->getFilePath($key);

        if (!file_exists($filePath)) {
            return false;
        }

        return unlink($filePath);
    }

    protected function doExists(StorageKey $key): bool
    {
        return file_exists($this->getFilePath($key));
    }

    protected function getFilePath(StorageKey $key): string
    {
        $filename = $key->identifier;

        if ($key->variant !== null) {
            $filename .= '.' . $key->variant;
        }

        $filename .= '.json';

        return $this->basePath . DIRECTORY_SEPARATOR . $key->type . DIRECTORY_SEPARATOR . $filename;
    }
}
