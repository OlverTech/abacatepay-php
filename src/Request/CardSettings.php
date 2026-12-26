<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Request;

/**
 * Configuração do cartão num checkout.
 */
final readonly class CardSettings extends Payload
{
    public function __construct(
        public int $maxInstallments,
        public ?bool $passFeesToCustomer = null,
    ) {
    }

    public function toArray(): array
    {
        return self::filled([
            'maxInstallments' => $this->maxInstallments,
            'passFeesToCustomer' => $this->passFeesToCustomer,
        ]);
    }
}
