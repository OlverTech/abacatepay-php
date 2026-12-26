<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Request;

/**
 * Novas tentativas de cobrança: total de tentativas, contando a primeira, e dias entre elas.
 */
final readonly class RetryPolicy extends Payload
{
    public function __construct(
        public int $maxRetry = 3,
        public int $retryEvery = 1,
    ) {
    }

    public function toArray(): array
    {
        return self::filled([
            'maxRetry' => $this->maxRetry,
            'retryEvery' => $this->retryEvery,
        ]);
    }
}
