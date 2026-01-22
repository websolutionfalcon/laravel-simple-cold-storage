<?php

namespace Websolutionfalcon\LaravelSimpleColdStorage\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Websolutionfalcon\LaravelSimpleColdStorage\Factories\ColdStorageFactory;
use Websolutionfalcon\LaravelSimpleColdStorage\Factories\EncoderFactory;
use Websolutionfalcon\LaravelSimpleColdStorage\Storage\LocalFileSystemColdStorage;

class ColdStorageFactoryTest extends TestCase
{
    protected ColdStorageFactory $factory;

    protected function setUp(): void
    {
        parent::setUp();
        $encoderFactory = new EncoderFactory;
        $this->factory = new ColdStorageFactory($encoderFactory);
    }

    public function test_creates_local_storage()
    {
        $storage = $this->factory->create('local', [
            'encoder' => 'json',
            'base_path' => '/tmp/test',
        ]);

        $this->assertInstanceOf(LocalFileSystemColdStorage::class, $storage);
    }

    public function test_throws_exception_for_unknown_driver()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Unsupported storage driver: unknown');

        $this->factory->create('unknown', ['encoder' => 'json']);
    }

    public function test_uses_default_encoder_if_not_specified()
    {
        $storage = $this->factory->create('local', [
            'base_path' => '/tmp/test',
        ]);

        $this->assertInstanceOf(LocalFileSystemColdStorage::class, $storage);
    }
}
