<?php

namespace Websolutionfalcon\LaravelSimpleColdStorage\Tests\Integration;

use PHPUnit\Framework\TestCase;
use Websolutionfalcon\LaravelSimpleColdStorage\DTOs\StorageKey;
use Websolutionfalcon\LaravelSimpleColdStorage\Encoders\JsonEncoder;
use Websolutionfalcon\LaravelSimpleColdStorage\Exceptions\StorageNotFoundException;
use Websolutionfalcon\LaravelSimpleColdStorage\Storage\LocalFileSystemColdStorage;

class LocalStorageIntegrationTest extends TestCase
{
    protected LocalFileSystemColdStorage $storage;
    protected string $tempDir;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tempDir = sys_get_temp_dir() . '/cold-storage-test-' . uniqid();
        mkdir($this->tempDir, 0755, true);

        $this->storage = new LocalFileSystemColdStorage(new JsonEncoder(), [
            'base_path' => $this->tempDir,
        ]);
    }

    protected function tearDown(): void
    {
        $this->removeDirectory($this->tempDir);
        parent::tearDown();
    }

    protected function removeDirectory(string $dir): void
    {
        if (!is_dir($dir)) {
            return;
        }

        $files = array_diff(scandir($dir), ['.', '..']);
        foreach ($files as $file) {
            $path = $dir . '/' . $file;
            is_dir($path) ? $this->removeDirectory($path) : unlink($path);
        }
        rmdir($dir);
    }

    public function test_stores_and_retrieves_data_without_variant()
    {
        $key = new StorageKey('orders', '12345');
        $data = ['order_id' => 12345, 'total' => 99.99];

        $this->storage->store($data, $key);
        $retrieved = $this->storage->retrieve($key);

        $this->assertEquals($data, $retrieved);
    }

    public function test_stores_and_retrieves_data_with_variant()
    {
        $key = new StorageKey('users', '789', 'profile');
        $data = ['name' => 'John Doe', 'email' => 'john@example.com'];

        $this->storage->store($data, $key);
        $retrieved = $this->storage->retrieve($key);

        $this->assertEquals($data, $retrieved);
    }

    public function test_creates_directories_automatically()
    {
        $key = new StorageKey('deeply', 'nested');
        $data = ['test' => true];

        $this->storage->store($data, $key);

        $expectedDir = $this->tempDir . '/deeply';
        $this->assertDirectoryExists($expectedDir);
    }

    public function test_overwrites_existing_data()
    {
        $key = new StorageKey('products', '456');
        $initialData = ['price' => 50];
        $updatedData = ['price' => 75];

        $this->storage->store($initialData, $key);
        $this->storage->store($updatedData, $key);
        $retrieved = $this->storage->retrieve($key);

        $this->assertEquals($updatedData, $retrieved);
    }

    public function test_deletes_data()
    {
        $key = new StorageKey('temp', '999');
        $data = ['temporary' => true];

        $this->storage->store($data, $key);
        $this->assertTrue($this->storage->exists($key));

        $deleted = $this->storage->delete($key);
        $this->assertTrue($deleted);
        $this->assertFalse($this->storage->exists($key));
    }

    public function test_delete_returns_false_for_non_existent_data()
    {
        $key = new StorageKey('nonexistent', '000');

        $deleted = $this->storage->delete($key);
        $this->assertFalse($deleted);
    }

    public function test_exists_returns_true_for_stored_data()
    {
        $key = new StorageKey('test', '1');
        $data = ['exists' => true];

        $this->storage->store($data, $key);
        $this->assertTrue($this->storage->exists($key));
    }

    public function test_exists_returns_false_for_non_stored_data()
    {
        $key = new StorageKey('test', '2');

        $this->assertFalse($this->storage->exists($key));
    }

    public function test_throws_exception_when_retrieving_non_existent_data()
    {
        $this->expectException(StorageNotFoundException::class);

        $key = new StorageKey('missing', '404');
        $this->storage->retrieve($key);
    }

    public function test_file_path_format_without_variant()
    {
        $key = new StorageKey('orders', '12345');
        $data = ['test' => true];

        $this->storage->store($data, $key);

        $expectedPath = $this->tempDir . '/orders/12345.json';
        $this->assertFileExists($expectedPath);
    }

    public function test_file_path_format_with_variant()
    {
        $key = new StorageKey('users', '789', 'profile');
        $data = ['test' => true];

        $this->storage->store($data, $key);

        $expectedPath = $this->tempDir . '/users/789.profile.json';
        $this->assertFileExists($expectedPath);
    }

    public function test_different_variants_store_separately()
    {
        $key1 = new StorageKey('users', '1', 'v1');
        $key2 = new StorageKey('users', '1', 'v2');
        $data1 = ['version' => 1];
        $data2 = ['version' => 2];

        $this->storage->store($data1, $key1);
        $this->storage->store($data2, $key2);

        $this->assertEquals($data1, $this->storage->retrieve($key1));
        $this->assertEquals($data2, $this->storage->retrieve($key2));
    }
}
