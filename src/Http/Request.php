<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Http;

use SensitiveParameter;

/**
 * Requisição HTTP pronta para envio.
 */
final readonly class Request
{
    /**
     * @param array<string, string> $headers
     */
    public function __construct(
        public string $method,
        public string $url,
        #[SensitiveParameter]
        public array $headers = [],
        #[SensitiveParameter]
        public string $body = '',
    ) {
    }

    /**
     * Tira a chave e os dados pessoais de `var_dump()` e `print_r()`.
     *
     * @return array<string, mixed>
     */
    public function __debugInfo(): array
    {
        return [
            'method' => $this->method,
            'url' => strtok($this->url, '?'),
            'headers' => array_keys($this->headers),
            'body' => strlen($this->body) . ' bytes',
        ];
    }
}
