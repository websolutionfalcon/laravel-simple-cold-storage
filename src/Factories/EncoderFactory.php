<?php

namespace Websolutionfalcon\LaravelSimpleColdStorage\Factories;

use Websolutionfalcon\LaravelSimpleColdStorage\Contracts\EncoderInterface;
use Websolutionfalcon\LaravelSimpleColdStorage\Encoders\JsonEncoder;

class EncoderFactory
{
    public function create(string $type): EncoderInterface
    {
        return match ($type) {
            'json' => new JsonEncoder(),
            default => throw new \InvalidArgumentException("Unsupported encoder type: {$type}"),
        };
    }
}
