<?php

namespace Websolutionfalcon\LaravelSimpleColdStorage\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Websolutionfalcon\LaravelSimpleColdStorage\DTOs\StorageKey;
use Websolutionfalcon\LaravelSimpleColdStorage\Exceptions\InvalidStorageKeyException;

class StorageKeyTest extends TestCase
{
    public function test_creates_storage_key_without_variant()
    {
        $key = new StorageKey('orders', '12345');

        $this->assertEquals('orders', $key->type);
        $this->assertEquals('12345', $key->identifier);
        $this->assertNull($key->variant);
    }

    public function test_creates_storage_key_with_variant()
    {
        $key = new StorageKey('users', '789', 'archived');

        $this->assertEquals('users', $key->type);
        $this->assertEquals('789', $key->identifier);
        $this->assertEquals('archived', $key->variant);
    }

    public function test_to_string_without_variant()
    {
        $key = new StorageKey('chats', '456');

        $this->assertEquals('chats:456', $key->toString());
        $this->assertEquals('chats:456', (string) $key);
    }

    public function test_to_string_with_variant()
    {
        $key = new StorageKey('orders', '123', 'backup');

        $this->assertEquals('orders:123:backup', $key->toString());
    }

    public function test_from_string_without_variant()
    {
        $key = StorageKey::fromString('products:999');

        $this->assertEquals('products', $key->type);
        $this->assertEquals('999', $key->identifier);
        $this->assertNull($key->variant);
    }

    public function test_from_string_with_variant()
    {
        $key = StorageKey::fromString('users:555:profile');

        $this->assertEquals('users', $key->type);
        $this->assertEquals('555', $key->identifier);
        $this->assertEquals('profile', $key->variant);
    }

    public function test_throws_exception_for_empty_type()
    {
        $this->expectException(InvalidStorageKeyException::class);
        $this->expectExceptionMessage('Storage key type cannot be empty');

        new StorageKey('', '123');
    }

    public function test_throws_exception_for_empty_identifier()
    {
        $this->expectException(InvalidStorageKeyException::class);
        $this->expectExceptionMessage('Storage key identifier cannot be empty');

        new StorageKey('orders', '');
    }

    public function test_throws_exception_for_invalid_type_characters()
    {
        $this->expectException(InvalidStorageKeyException::class);

        new StorageKey('invalid type!', '123');
    }

    public function test_throws_exception_for_invalid_identifier_characters()
    {
        $this->expectException(InvalidStorageKeyException::class);

        new StorageKey('orders', 'invalid id@');
    }

    public function test_throws_exception_for_invalid_variant_characters()
    {
        $this->expectException(InvalidStorageKeyException::class);

        new StorageKey('orders', '123', 'invalid variant!');
    }

    public function test_throws_exception_for_invalid_string_format()
    {
        $this->expectException(InvalidStorageKeyException::class);
        $this->expectExceptionMessage('Invalid storage key format');

        StorageKey::fromString('onlyonepart');
    }

    public function test_throws_exception_for_too_many_parts()
    {
        $this->expectException(InvalidStorageKeyException::class);
        $this->expectExceptionMessage('Invalid storage key format');

        StorageKey::fromString('too:many:parts:here');
    }

    public function test_allows_valid_characters()
    {
        $key = new StorageKey('orders_test', '123-456', 'backup_v1');

        $this->assertEquals('orders_test', $key->type);
        $this->assertEquals('123-456', $key->identifier);
        $this->assertEquals('backup_v1', $key->variant);
    }
}
