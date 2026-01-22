<?php

namespace Websolutionfalcon\LaravelSimpleColdStorage\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Websolutionfalcon\LaravelSimpleColdStorage\Encoders\JsonEncoder;
use Websolutionfalcon\LaravelSimpleColdStorage\Factories\EncoderFactory;

class EncoderFactoryTest extends TestCase
{
    protected EncoderFactory $factory;

    protected function setUp(): void
    {
        parent::setUp();
        $this->factory = new EncoderFactory();
    }

    public function test_creates_json_encoder()
    {
        $encoder = $this->factory->create('json');

        $this->assertInstanceOf(JsonEncoder::class, $encoder);
    }

    public function test_throws_exception_for_unknown_encoder()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Unsupported encoder type: unknown');

        $this->factory->create('unknown');
    }
}
