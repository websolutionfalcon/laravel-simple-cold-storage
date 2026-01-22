<?php

namespace Websolutionfalcon\LaravelSimpleColdStorage\DTOs;

use Spatie\LaravelData\Attributes\Validation\Regex;
use Spatie\LaravelData\Data;
use Websolutionfalcon\LaravelSimpleColdStorage\Exceptions\InvalidStorageKeyException;

class StorageKey extends Data
{
    /**
     * @throws InvalidStorageKeyException
     */
    public function __construct(
        #[Regex('/^[a-zA-Z0-9_-]+$/')]
        public readonly string $type,
        #[Regex('/^[a-zA-Z0-9_-]+$/')]
        public readonly string $identifier,
        #[Regex('/^[a-zA-Z0-9_-]+$/')]
        public readonly ?string $variant = null
    ) {
        // Manual validation for direct instantiation
        $this->validateType($type);
        $this->validateIdentifier($identifier);
        if ($variant !== null) {
            $this->validateVariant($variant);
        }
    }

    public function toString(): string
    {
        $parts = [$this->type, $this->identifier];

        if ($this->variant !== null) {
            $parts[] = $this->variant;
        }

        return implode(':', $parts);
    }

    /**
     * @throws InvalidStorageKeyException
     */
    public static function fromString(string $key): self
    {
        $parts = explode(':', $key);

        if (count($parts) < 2 || count($parts) > 3) {
            throw new InvalidStorageKeyException(
                "Invalid storage key format. Expected 'type:identifier' or 'type:identifier:variant', got: {$key}"
            );
        }

        return new self(
            type: $parts[0],
            identifier: $parts[1],
            variant: $parts[2] ?? null
        );
    }

    public function __toString(): string
    {
        return $this->toString();
    }

    /**
     * @throws InvalidStorageKeyException
     */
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

    /**
     * @throws InvalidStorageKeyException
     */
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

    /**
     * @throws InvalidStorageKeyException
     */
    private function validateVariant(?string $variant): void
    {
        if ($variant !== null && ! preg_match('/^[a-zA-Z0-9_-]+$/', $variant)) {
            throw new InvalidStorageKeyException(
                "Storage key variant must contain only alphanumeric characters, underscores, and hyphens. Got: {$variant}"
            );
        }
    }
}
