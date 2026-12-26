<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Model;

/**
 * Política de novas tentativas de cobrança de uma assinatura.
 */
final readonly class RetryPolicy extends Model
{
    public ?int $maxRetry;
    public ?int $retryEvery;

    public function __construct(array $raw)
    {
        parent::__construct($raw);

        $data = new Data($raw);
        $this->maxRetry = $data->int('maxRetry');
        $this->retryEvery = $data->int('retryEvery');
    }
}
