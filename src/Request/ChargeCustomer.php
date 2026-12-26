<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Request;

/**
 * Pagador de uma cobrança transparente. Em Pix e cartão, informe também `email` e `cellphone`.
 */
final readonly class ChargeCustomer extends Payload
{
    public function __construct(
        public string $name,
        public string $taxId,
        public ?string $email = null,
        public ?string $cellphone = null,
    ) {
    }

    public function toArray(): array
    {
        return self::filled([
            'name' => $this->name,
            'taxId' => $this->taxId,
            'email' => $this->email,
            'cellphone' => $this->cellphone,
        ]);
    }
}
