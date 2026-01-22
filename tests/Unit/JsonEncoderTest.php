<?php

namespace Websolutionfalcon\LaravelSimpleColdStorage\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Websolutionfalcon\LaravelSimpleColdStorage\Encoders\JsonEncoder;
use Websolutionfalcon\LaravelSimpleColdStorage\Exceptions\EncodingException;

class JsonEncoderTest extends TestCase
{
    protected JsonEncoder $encoder;

    protected function setUp(): void
    {
        parent::setUp();
        $this->encoder = new JsonEncoder;
    }

    public function test_encodes_array_to_json()
    {
        $data = ['name' => 'John', 'age' => 30];
        $encoded = $this->encoder->encode($data);

        $this->assertIsString($encoded);
        $this->assertJson($encoded);
        $this->assertEquals('{"name":"John","age":30}', $encoded);
    }

    public function test_encodes_object_to_json()
    {
        $data = (object) ['key' => 'value'];
        $encoded = $this->encoder->encode($data);

        $this->assertIsString($encoded);
        $this->assertJson($encoded);
    }

    public function test_encodes_string_to_json()
    {
        $encoded = $this->encoder->encode('simple string');

        $this->assertEquals('"simple string"', $encoded);
    }

    public function test_encodes_number_to_json()
    {
        $encoded = $this->encoder->encode(42);

        $this->assertEquals('42', $encoded);
    }

    public function test_encodes_null_to_json()
    {
        $encoded = $this->encoder->encode(null);

        $this->assertEquals('null', $encoded);
    }

    public function test_decodes_json_to_array()
    {
        $json = '{"name":"Jane","age":25}';
        $decoded = $this->encoder->decode($json);

        $this->assertIsArray($decoded);
        $this->assertEquals(['name' => 'Jane', 'age' => 25], $decoded);
    }

    public function test_decodes_json_string()
    {
        $json = '"hello world"';
        $decoded = $this->encoder->decode($json);

        $this->assertEquals('hello world', $decoded);
    }

    public function test_decodes_json_number()
    {
        $json = '123';
        $decoded = $this->encoder->decode($json);

        $this->assertEquals(123, $decoded);
    }

    public function test_decodes_json_null()
    {
        $json = 'null';
        $decoded = $this->encoder->decode($json);

        $this->assertNull($decoded);
    }

    public function test_throws_exception_for_invalid_json()
    {
        $this->expectException(EncodingException::class);
        $this->expectExceptionMessage('Failed to decode JSON data');

        $this->encoder->decode('invalid json{');
    }

    public function test_throws_exception_for_unencodable_data()
    {
        $this->expectException(EncodingException::class);
        $this->expectExceptionMessage('Failed to encode data to JSON');

        // Resources cannot be JSON encoded
        $resource = fopen('php://memory', 'r');
        try {
            $this->encoder->encode(['resource' => $resource]);
        } finally {
            fclose($resource);
        }
    }

    public function test_returns_correct_content_type()
    {
        $contentType = $this->encoder->getContentType();

        $this->assertEquals('application/json', $contentType);
    }

    public function test_returns_correct_file_extension()
    {
        $extension = $this->encoder->getFileExtension();

        $this->assertEquals('json', $extension);
    }

    public function test_round_trip_encoding()
    {
        $original = [
            'string' => 'value',
            'number' => 42,
            'nested' => ['array' => [1, 2, 3]],
            'null' => null,
        ];

        $encoded = $this->encoder->encode($original);
        $decoded = $this->encoder->decode($encoded);

        $this->assertEquals($original, $decoded);
    }

    public function test_preserves_unicode_characters()
    {
        $data = ['text' => 'Hello 世界 🌍'];
        $encoded = $this->encoder->encode($data);
        $decoded = $this->encoder->decode($encoded);

        $this->assertEquals($data, $decoded);
    }
}
