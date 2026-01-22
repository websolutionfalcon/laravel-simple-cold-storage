<?php

namespace Websolutionfalcon\LaravelSimpleColdStorage\Tests\Integration;

use Illuminate\Support\Facades\File;
use Websolutionfalcon\LaravelSimpleColdStorage\DTOs\StorageKey;
use Websolutionfalcon\LaravelSimpleColdStorage\Facades\LaravelSimpleColdStorage;
use Websolutionfalcon\LaravelSimpleColdStorage\Tests\TestCase;

class FacadeIntegrationTest extends TestCase
{
    protected function tearDown(): void
    {
        $path = storage_path('cold-storage');
        if (File::exists($path)) {
            File::deleteDirectory($path);
        }

        parent::tearDown();
    }

    public function test_facade_stores_and_retrieves_data()
    {
        $key = new StorageKey('orders', '12345');
        $data = ['order_id' => 12345, 'total' => 99.99];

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
}
