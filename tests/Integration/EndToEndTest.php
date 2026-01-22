<?php

namespace Websolutionfalcon\LaravelSimpleColdStorage\Tests\Integration;

use Illuminate\Support\Facades\Schema;
use Websolutionfalcon\LaravelSimpleColdStorage\DTOs\StorageKey;
use Websolutionfalcon\LaravelSimpleColdStorage\Facades\LaravelSimpleColdStorage;
use Websolutionfalcon\LaravelSimpleColdStorage\Tests\TestCase;

class EndToEndTest extends TestCase
{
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

        // Override default storage to use mysql for these tests
        config(['laravel-simple-cold-storage.default' => 'mysql']);
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('cold_storage');
        parent::tearDown();
    }

    public function test_facade_stores_and_retrieves_data()
    {
        $key = new StorageKey('orders', '12345');
        $data = ['order_id' => 12345, 'total' => 99.99, 'items' => ['item1', 'item2']];

        LaravelSimpleColdStorage::store($data, $key);
        $retrieved = LaravelSimpleColdStorage::retrieve($key);

        $this->assertEquals($data, $retrieved);
    }

    public function test_facade_checks_existence()
    {
        $key = new StorageKey('products', '456');

        $this->assertFalse(LaravelSimpleColdStorage::exists($key));

        LaravelSimpleColdStorage::store(['name' => 'Product A'], $key);

        $this->assertTrue(LaravelSimpleColdStorage::exists($key));
    }

    public function test_facade_deletes_data()
    {
        $key = new StorageKey('temp', '789');
        $data = ['temporary' => true];

        LaravelSimpleColdStorage::store($data, $key);
        $this->assertTrue(LaravelSimpleColdStorage::exists($key));

        $deleted = LaravelSimpleColdStorage::delete($key);
        $this->assertTrue($deleted);
        $this->assertFalse(LaravelSimpleColdStorage::exists($key));
    }

    public function test_can_use_explicit_storage_backend()
    {
        $key = new StorageKey('test', '1');
        $data = ['backend' => 'mysql'];

        LaravelSimpleColdStorage::store($data, $key, 'mysql');
        $retrieved = LaravelSimpleColdStorage::retrieve($key, 'mysql');

        $this->assertEquals($data, $retrieved);
    }

    public function test_storage_key_from_string()
    {
        $key = StorageKey::fromString('users:123:profile');
        $data = ['name' => 'Jane Doe'];

        LaravelSimpleColdStorage::store($data, $key);
        $retrieved = LaravelSimpleColdStorage::retrieve($key);

        $this->assertEquals($data, $retrieved);
    }

    public function test_handles_large_data()
    {
        $key = new StorageKey('large', '1');
        $data = [
            'items' => array_fill(0, 1000, ['id' => 1, 'name' => 'Item', 'description' => 'Long description']),
        ];

        LaravelSimpleColdStorage::store($data, $key);
        $retrieved = LaravelSimpleColdStorage::retrieve($key);

        $this->assertEquals($data, $retrieved);
        $this->assertCount(1000, $retrieved['items']);
    }

    public function test_multiple_concurrent_operations()
    {
        $keys = [];
        $data = [];

        // Store multiple items
        for ($i = 1; $i <= 10; $i++) {
            $keys[$i] = new StorageKey('batch', (string) $i);
            $data[$i] = ['id' => $i, 'value' => "Value {$i}"];
            LaravelSimpleColdStorage::store($data[$i], $keys[$i]);
        }

        // Verify all items exist
        for ($i = 1; $i <= 10; $i++) {
            $this->assertTrue(LaravelSimpleColdStorage::exists($keys[$i]));
            $this->assertEquals($data[$i], LaravelSimpleColdStorage::retrieve($keys[$i]));
        }

        // Delete half of them
        for ($i = 1; $i <= 5; $i++) {
            LaravelSimpleColdStorage::delete($keys[$i]);
        }

        // Verify deletions
        for ($i = 1; $i <= 5; $i++) {
            $this->assertFalse(LaravelSimpleColdStorage::exists($keys[$i]));
        }

        for ($i = 6; $i <= 10; $i++) {
            $this->assertTrue(LaravelSimpleColdStorage::exists($keys[$i]));
        }
    }
}
