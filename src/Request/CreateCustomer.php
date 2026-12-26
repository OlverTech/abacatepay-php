<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Request;

/**
 * Dados de um cliente. Se já existir um com o mesmo CPF/CNPJ, e-mail ou celular, a API o atualiza.
 */
final readonly class CreateCustomer extends Payload
{
    /**
     * @param array<string, string>|null $metadata
     */
    public function __construct(
        public string $email,
        public ?string $name = null,
        public ?string $cellphone = null,
        public ?string $taxId = null,
        public ?string $zipCode = null,
        public ?Address $address = null,
        public ?array $metadata = null,
    ) {
    }

    public function toArray(): array
    {
        return self::filled([
            'email' => $this->email,
            'name' => $this->name,
            'cellphone' => $this->cellphone,
            'taxId' => $this->taxId,
            'zipCode' => $this->zipCode,
            'address' => $this->address,
            'metadata' => self::map($this->metadata),
        ]);
    }
}
