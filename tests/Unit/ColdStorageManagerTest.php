<?php

namespace Websolutionfalcon\LaravelSimpleColdStorage\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Websolutionfalcon\LaravelSimpleColdStorage\ColdStorageManager;
use Websolutionfalcon\LaravelSimpleColdStorage\Contracts\ColdStorageInterface;
use Websolutionfalcon\LaravelSimpleColdStorage\DTOs\StorageKey;
use Websolutionfalcon\LaravelSimpleColdStorage\Factories\ColdStorageFactory;

class ColdStorageManagerTest extends TestCase
{
    protected function createManager(array $config = []): ColdStorageManager
    {
        $defaultConfig = [
            'default' => 'mysql',
            'storages' => [
                'mysql' => [
                    'driver' => 'mysql',
                    'encoder' => 'json',
                ],
            ],
        ];

        $factory = $this->createMock(ColdStorageFactory::class);
        $storage = $this->createMock(ColdStorageInterface::class);

        $factory->method('create')->willReturn($storage);

        return new ColdStorageManager($factory, array_merge($defaultConfig, $config));
    }

    public function test_uses_default_storage_when_none_specified()
    {
        $manager = $this->createManager();
        $key = new StorageKey('test', '1');

        $storage = $manager->getStorage();

        $this->assertInstanceOf(ColdStorageInterface::class, $storage);
    }

    public function test_throws_exception_for_non_existent_storage()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Storage configuration not found: nonexistent');

        $manager = $this->createManager();
        $manager->getStorage('nonexistent');
    }

    public function test_lazy_loads_storage_instances()
    {
        $factory = $this->createMock(ColdStorageFactory::class);
        $storage = $this->createMock(ColdStorageInterface::class);

        $factory->expects($this->once())
            ->method('create')
            ->willReturn($storage);

        $config = [
            'default' => 'mysql',
            'storages' => [
                'mysql' => ['driver' => 'mysql', 'encoder' => 'json'],
            ],
        ];

        $manager = new ColdStorageManager($factory, $config);

        // First call creates the storage
        $storage1 = $manager->getStorage('mysql');
        // Second call returns the same instance
        $storage2 = $manager->getStorage('mysql');

        $this->assertSame($storage1, $storage2);
    }
}
