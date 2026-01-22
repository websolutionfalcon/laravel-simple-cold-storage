<?php

namespace Websolutionfalcon\LaravelSimpleColdStorage\DTOs;

use Websolutionfalcon\LaravelSimpleColdStorage\Exceptions\InvalidStorageKeyException;

class StorageKey
{
    public readonly string $type;

    public readonly string $identifier;

    public readonly ?string $variant;

    public function __construct(string $type, string $identifier, ?string $variant = null)
    {
        $this->validateType($type);
        $this->validateIdentifier($identifier);
        if ($variant !== null) {
            $this->validateVariant($variant);
        }

        $this->type = $type;
        $this->identifier = $identifier;
        $this->variant = $variant;
    }

    public function toString(): string
    {
        $parts = [$this->type, $this->identifier];

        if ($this->variant !== null) {
            $parts[] = $this->variant;
        }

        return implode(':', $parts);
    }

    public static function fromString(string $key): self
    {
        $parts = explode(':', $key);

        if (count($parts) < 2 || count($parts) > 3) {
            throw new InvalidStorageKeyException(
                "Invalid storage key format. Expected 'type:identifier' or 'type:identifier:variant', got: {$key}"
            );
        }

        return new self(
            $parts[0],
            $parts[1],
            $parts[2] ?? null
        );
    }

    public function __toString(): string
    {
        return $this->toString();
    }

    private function validateType(string $type): void
    {
        if (empty($type)) {
            throw new InvalidStorageKeyException('Storage key type cannot be empty');
        }

        if (! preg_match('/^[a-zA-Z0-9_-]+$/', $type)) {
            throw new InvalidStorageKeyException(
                "Storage key type must contain only alphanumeric characters, underscores, and hyphens. Got: {$type}"
            );
        }
    }

    private function validateIdentifier(string $identifier): void
    {
        if (empty($identifier)) {
            throw new InvalidStorageKeyException('Storage key identifier cannot be empty');
        }

        if (! preg_match('/^[a-zA-Z0-9_-]+$/', $identifier)) {
            throw new InvalidStorageKeyException(
                "Storage key identifier must contain only alphanumeric characters, underscores, and hyphens. Got: {$identifier}"
            );
        }
    }

    private function validateVariant(?string $variant): void
    {
        if ($variant !== null && ! preg_match('/^[a-zA-Z0-9_-]+$/', $variant)) {
            throw new InvalidStorageKeyException(
                "Storage key variant must contain only alphanumeric characters, underscores, and hyphens. Got: {$variant}"
            );
        }
    }
}
