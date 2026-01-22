<?php

namespace Websolutionfalcon\LaravelSimpleColdStorage\Contracts;

use Websolutionfalcon\LaravelSimpleColdStorage\Exceptions\EncodingException;

interface EncoderInterface
{
    /**
     * Encode data to a string representation.
     *
     * @param  mixed  $data  The data to encode
     * @return string The encoded data
     *
     * @throws EncodingException
     */
    public function encode(mixed $data): string;

    /**
     * Decode a string representation back to data.
     *
     * @param  string  $data  The encoded data
     * @return mixed The decoded data
     *
     * @throws EncodingException
     */
    public function decode(string $data): mixed;

    /**
     * Get the content type for this encoder.
     *
     * @return string The content type (e.g., 'application/json')
     */
    public function getContentType(): string;

    /**
     * Get the file extension for this encoder.
     *
     * @return string The file extension without the dot (e.g., 'json', 'msgpack')
     */
    public function getFileExtension(): string;
}
