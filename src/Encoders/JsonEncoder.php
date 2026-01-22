<?php

namespace Websolutionfalcon\LaravelSimpleColdStorage\Encoders;

use JsonException;
use Websolutionfalcon\LaravelSimpleColdStorage\Contracts\EncoderInterface;
use Websolutionfalcon\LaravelSimpleColdStorage\Exceptions\EncodingException;

class JsonEncoder implements EncoderInterface
{
    public function encode(mixed $data): string
    {
        try {
            return json_encode($data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        } catch (JsonException $e) {
            throw new EncodingException('Failed to encode data to JSON: '.$e->getMessage(), 0, $e);
        }
    }

    public function decode(string $data): mixed
    {
        try {
            return json_decode($data, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            throw new EncodingException('Failed to decode JSON data: '.$e->getMessage(), 0, $e);
        }
    }

    public function getContentType(): string
    {
        return 'application/json';
    }

    public function getFileExtension(): string
    {
        return 'json';
    }
}
