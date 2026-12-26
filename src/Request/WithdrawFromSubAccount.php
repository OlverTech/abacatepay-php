<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Request;

/**
 * Saque de uma subconta para a chave CPF/CNPJ do titular. `externalId` é a chave de idempotência.
 */
final readonly class WithdrawFromSubAccount extends Payload
{
    public function __construct(
        public string $id,
        public int $amount,
        public string $externalId,
        public ?string $description = null,
    ) {
    }

    public function toArray(): array
    {
        return self::filled([
            'id' => $this->id,
            'amount' => $this->amount,
            'externalId' => $this->externalId,
            'description' => $this->description,
        ]);
    }
}
