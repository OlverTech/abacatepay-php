<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay;

use OlverTech\AbacatePay\Exception\InvalidInputException;
use SensitiveParameter;

/**
 * Configuração do cliente. O ambiente (Modo Teste ou produção) vem da chave, não da URL.
 */
final readonly class Config
{
    public const string DEFAULT_BASE_URL = 'https://api.abacatepay.com/v2';

    public string $baseUrl;

    private string $apiKey;

    /**
     * @param float $timeout limite de cada requisição, em segundos
     * @param float $connectTimeout limite da conexão, em segundos
     * @param int $maxRetries repetições automáticas, só quando não há risco de repetir a operação
     */
    public function __construct(
        #[SensitiveParameter]
        string $apiKey,
        string $baseUrl = self::DEFAULT_BASE_URL,
        public float $timeout = 30.0,
        public float $connectTimeout = 10.0,
        public int $maxRetries = 2,
    ) {
        if (preg_match('/^[\x21-\x7E]+$/D', $apiKey) !== 1) {
            throw new InvalidInputException('A chave da API está vazia ou tem caracteres inválidos.');
        }

        if ($timeout <= 0 || $connectTimeout <= 0 || $maxRetries < 0) {
            throw new InvalidInputException('Os tempos limite precisam ser positivos e as repetições, zero ou mais.');
        }

        $this->apiKey = $apiKey;
        $this->baseUrl = self::safeUrl($baseUrl);
    }

    public function authorization(): string
    {
        return 'Bearer ' . $this->apiKey;
    }

    /**
     * Se a chave é do Modo Teste (`abc_dev_...`).
     */
    public function isTestMode(): bool
    {
        return str_starts_with($this->apiKey, 'abc_dev_');
    }

    /**
     * Mesma configuração com outra credencial.
     */
    public function withApiKey(#[SensitiveParameter] string $apiKey): self
    {
        return new self($apiKey, $this->baseUrl, $this->timeout, $this->connectTimeout, $this->maxRetries);
    }

    /**
     * Tira a chave de um texto antes que ele vire mensagem de exceção.
     */
    public function redact(string $text): string
    {
        return str_replace($this->apiKey, '[chave oculta]', $text);
    }

    /**
     * @return array<string, mixed>
     */
    public function __debugInfo(): array
    {
        return [
            'apiKey' => '[chave oculta]',
            'baseUrl' => $this->baseUrl,
            'timeout' => $this->timeout,
            'connectTimeout' => $this->connectTimeout,
            'maxRetries' => $this->maxRetries,
        ];
    }

    private static function safeUrl(string $url): string
    {
        $scheme = parse_url($url, PHP_URL_SCHEME);
        $local = in_array(parse_url($url, PHP_URL_HOST), ['localhost', '127.0.0.1'], true);

        if ($scheme !== 'https' && ! ($scheme === 'http' && $local)) {
            throw new InvalidInputException('A URL base precisa usar HTTPS (HTTP só é aceito em localhost).');
        }

        return rtrim($url, '/');
    }
}
