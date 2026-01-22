<?php

namespace Websolutionfalcon\LaravelSimpleColdStorage\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Websolutionfalcon\LaravelSimpleColdStorage\ColdStorageManager;
use Websolutionfalcon\LaravelSimpleColdStorage\Contracts\ColdStorageInterface;
use Websolutionfalcon\LaravelSimpleColdStorage\DTOs\StorageKey;
use Websolutionfalcon\LaravelSimpleColdStorage\Factories\ColdStorageFactory;

class ColdStorageManagerTest extends TestCase
{
    public function test_delegates_store_to_storage()
    {
        $factory = $this->createMock(ColdStorageFactory::class);
        $storage = $this->createMock(ColdStorageInterface::class);

        $factory->expects($this->once())
            ->method('create')
            ->with('local', ['base_path' => '/tmp/test'])
            ->willReturn($storage);

        $config = ['base_path' => '/tmp/test'];
        $manager = new ColdStorageManager($factory, $config);

        $key = new StorageKey('test', '1');
        $data = ['foo' => 'bar'];

        $storage->expects($this->once())
            ->method('store')
            ->with($data, $key);

        $manager->store($data, $key);
    }

    public function test_delegates_retrieve_to_storage()
    {
        $factory = $this->createMock(ColdStorageFactory::class);
        $storage = $this->createMock(ColdStorageInterface::class);

        $factory->method('create')->willReturn($storage);

        $manager = new ColdStorageManager($factory, ['base_path' => '/tmp/test']);

        $key = new StorageKey('test', '1');
        $expectedData = ['foo' => 'bar'];

        $storage->expects($this->once())
            ->method('retrieve')
            ->with($key)
            ->willReturn($expectedData);

        $result = $manager->retrieve($key);

        $this->assertEquals($expectedData, $result);
    }

    public function test_delegates_delete_to_storage()
    {
        $factory = $this->createMock(ColdStorageFactory::class);
        $storage = $this->createMock(ColdStorageInterface::class);

        $factory->method('create')->willReturn($storage);

        $manager = new ColdStorageManager($factory, ['base_path' => '/tmp/test']);

        $key = new StorageKey('test', '1');

        $storage->expects($this->once())
            ->method('delete')
            ->with($key)
            ->willReturn(true);

        $result = $manager->delete($key);

        $this->assertTrue($result);
    }

    public function test_delegates_exists_to_storage()
    {
        $factory = $this->createMock(ColdStorageFactory::class);
        $storage = $this->createMock(ColdStorageInterface::class);

        $factory->method('create')->willReturn($storage);

        $manager = new ColdStorageManager($factory, ['base_path' => '/tmp/test']);

        $key = new StorageKey('test', '1');

        $storage->expects($this->once())
            ->method('exists')
            ->with($key)
            ->willReturn(true);

        $result = $manager->exists($key);

        $this->assertTrue($result);
    }
}
