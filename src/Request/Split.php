<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Request;

/**
 * Parte de um Pix creditada numa subconta, em centavos.
 */
final readonly class Split extends Payload
{
    public function __construct(
        public string $subAccountId,
        public int $amount,
    ) {
    }

    public function toArray(): array
    {
        return self::filled([
            'subAccountId' => $this->subAccountId,
            'amount' => $this->amount,
        ]);
    }
}
