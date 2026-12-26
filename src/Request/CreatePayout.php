<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Request;

/**
 * Saque para uma chave Pix do mesmo CPF ou CNPJ da conta. Sem `externalId`, cada chamada cria um saque novo.
 */
final readonly class CreatePayout extends Payload
{
    public function __construct(
        public int $amount,
        public PixKey $pix,
        public ?string $externalId = null,
        public ?string $description = null,
    ) {
    }

    public function toArray(): array
    {
        return self::filled([
            'amount' => $this->amount,
            'pix' => $this->pix,
            'externalId' => $this->externalId,
            'description' => $this->description,
        ]);
    }
}
