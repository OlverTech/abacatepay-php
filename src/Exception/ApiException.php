<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Exception;

/**
 * A API respondeu com erro. `getMessage()` traz o texto do campo `error`.
 */
abstract class ApiException extends AbacatePayException
{
    final public function __construct(
        string $message,
        public readonly int $statusCode,
        public readonly ?int $retryAfter = null,
    ) {
        parent::__construct($message, $statusCode);
    }

    /**
     * A API responde `400` também para recurso inexistente; a única diferença é o texto do erro.
     */
    public function isNotFound(): bool
    {
        return $this->statusCode === 404
            || preg_match('/\bnot found\b|não encontrad[ao]/iu', $this->getMessage()) === 1;
    }
}
