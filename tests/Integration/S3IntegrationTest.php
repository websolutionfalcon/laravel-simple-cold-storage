<?php

namespace Websolutionfalcon\LaravelSimpleColdStorage\Tests\Integration;

use Illuminate\Support\Facades\Storage;
use Websolutionfalcon\LaravelSimpleColdStorage\DTOs\StorageKey;
use Websolutionfalcon\LaravelSimpleColdStorage\Encoders\JsonEncoder;
use Websolutionfalcon\LaravelSimpleColdStorage\Exceptions\StorageNotFoundException;
use Websolutionfalcon\LaravelSimpleColdStorage\Storage\S3ColdStorage;
use Websolutionfalcon\LaravelSimpleColdStorage\Tests\TestCase;

class S3IntegrationTest extends TestCase
{
    protected S3ColdStorage $storage;
    protected string $testPrefix;

    protected function setUp(): void
    {
        parent::setUp();

        // Skip tests if S3 credentials are not configured
        if (!env('DO_SPACES_KEY') || !env('DO_SPACES_SECRET')) {
            $this->markTestSkipped('S3/Spaces credentials not configured in .env file');
        }

        // Use a unique test prefix to avoid conflicts
        $this->testPrefix = 'test-cold-storage-' . uniqid();

        $this->storage = new S3ColdStorage(new JsonEncoder(), [
            'disk' => 'spaces',
            'prefix' => $this->testPrefix,
        ]);
    }

    protected function tearDown(): void
    {
        // Clean up all test files
        if (isset($this->storage)) {
            try {
                $disk = Storage::disk('spaces');
                $files = $disk->allFiles($this->testPrefix);
                if (!empty($files)) {
                    $disk->delete($files);
                }
            } catch (\Exception $e) {
                // Ignore cleanup errors
            }
        }

        parent::tearDown();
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

    public function test_updates_existing_data()
    {
        $key = new StorageKey('products', '456');
        $initialData = ['name' => 'Product A', 'price' => 50];
        $updatedData = ['name' => 'Product A', 'price' => 75];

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

    public function test_handles_complex_nested_data()
    {
        $key = new StorageKey('complex', '1');
        $data = [
            'nested' => [
                'array' => [1, 2, 3],
                'object' => ['key' => 'value'],
            ],
            'string' => 'test',
            'number' => 42,
            'null' => null,
        ];

        $this->storage->store($data, $key);
        $retrieved = $this->storage->retrieve($key);

        $this->assertEquals($data, $retrieved);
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

    public function test_s3_key_format_without_variant()
    {
        $key = new StorageKey('orders', '12345');
        $data = ['test' => true];

        $this->storage->store($data, $key);

        // Verify the file exists with expected S3 key format
        $expectedPath = $this->testPrefix . '/orders/12345.json';
        $this->assertTrue(Storage::disk('spaces')->exists($expectedPath));
    }

    public function test_s3_key_format_with_variant()
    {
        $key = new StorageKey('users', '789', 'profile');
        $data = ['test' => true];

        $this->storage->store($data, $key);

        // Verify the file exists with expected S3 key format
        $expectedPath = $this->testPrefix . '/users/789.profile.json';
        $this->assertTrue(Storage::disk('spaces')->exists($expectedPath));
    }
}
