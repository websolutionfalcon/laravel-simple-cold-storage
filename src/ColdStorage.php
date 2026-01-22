<?php

namespace Websolutionfalcon\LaravelSimpleColdStorage;

use Illuminate\Support\Facades\Storage;
use Websolutionfalcon\LaravelSimpleColdStorage\Contracts\ColdStorageInterface;
use Websolutionfalcon\LaravelSimpleColdStorage\Contracts\EncoderInterface;
use Websolutionfalcon\LaravelSimpleColdStorage\DTOs\StorageKey;
use Websolutionfalcon\LaravelSimpleColdStorage\Exceptions\StorageNotFoundException;

class ColdStorage implements ColdStorageInterface
{
    public function __construct(
        protected EncoderInterface $encoder,
        protected string $disk = 'local',
        protected string $prefix = 'cold-storage'
    ) {}

    public static function fromSettings(EncoderInterface $encoder, array $settings): ColdStorageInterface
    {
        return new self(
            encoder: $encoder,
            disk: $settings['disk'] ?? 'local',
            prefix: $settings['prefix'] ?? 'cold-storage'
        );
    }

    public function store(mixed $data, StorageKey $key): void
    {
        $encoded = $this->encoder->encode($data);
        $path = $this->getPath($key);

        Storage::disk($this->disk)->put($path, $encoded);
    }

    public function retrieve(StorageKey $key): mixed
    {
        $path = $this->getPath($key);

        if (! Storage::disk($this->disk)->exists($path)) {
            throw new StorageNotFoundException(
                "Storage not found for key: {$key->toString()}"
            );
        }

        $encoded = Storage::disk($this->disk)->get($path);

        return $this->encoder->decode($encoded);
    }

    public function delete(StorageKey $key): bool
    {
        $path = $this->getPath($key);

        if (! Storage::disk($this->disk)->exists($path)) {
            return false;
        }

        return Storage::disk($this->disk)->delete($path);
    }

    public function exists(StorageKey $key): bool
    {
        return Storage::disk($this->disk)->exists($this->getPath($key));
    }

    protected function getPath(StorageKey $key): string
    {
        $filename = $key->identifier;

        if ($key->variant !== null) {
            $filename .= '.'.$key->variant;
        }

        $filename .= '.'.$this->encoder->getFileExtension();

        return $this->prefix.'/'.$key->type.'/'.$filename;
    }
}
