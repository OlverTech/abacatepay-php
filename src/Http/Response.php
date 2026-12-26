<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Http;

/**
 * Resposta HTTP.
 */
final readonly class Response
{
    /** @var array<string, string> */
    private array $headers;

    /**
     * @param array<string, string> $headers
     */
    public function __construct(public int $statusCode, public string $body = '', array $headers = [])
    {
        $this->headers = array_change_key_case($headers);
    }

    public function header(string $name): ?string
    {
        return $this->headers[strtolower($name)] ?? null;
    }
}
