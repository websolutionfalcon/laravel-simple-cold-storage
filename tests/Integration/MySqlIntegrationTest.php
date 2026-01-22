<?php

namespace Websolutionfalcon\LaravelSimpleColdStorage\Tests\Integration;

use Illuminate\Support\Facades\Schema;
use Websolutionfalcon\LaravelSimpleColdStorage\DTOs\StorageKey;
use Websolutionfalcon\LaravelSimpleColdStorage\Encoders\JsonEncoder;
use Websolutionfalcon\LaravelSimpleColdStorage\Exceptions\StorageNotFoundException;
use Websolutionfalcon\LaravelSimpleColdStorage\Storage\MySqlColdStorage;
use Websolutionfalcon\LaravelSimpleColdStorage\Tests\TestCase;

class MySqlIntegrationTest extends TestCase
{
    protected MySqlColdStorage $storage;

    protected function setUp(): void
    {
        parent::setUp();

        // Create the cold_storage table
        Schema::create('cold_storage', function ($table) {
            $table->id();
            $table->string('type')->index();
            $table->string('identifier');
            $table->string('variant')->nullable();
            $table->longText('data');
            $table->timestamps();

            $table->unique(['type', 'identifier', 'variant']);
            $table->index(['type', 'identifier']);
        });

        $this->storage = new MySqlColdStorage(new JsonEncoder(), [
            'table' => 'cold_storage',
            'connection' => 'testing',
        ]);
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('cold_storage');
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
}
