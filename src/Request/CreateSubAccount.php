<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Request;

/**
 * Dados de uma subconta. Repetir com o mesmo CPF ou CNPJ devolve a que já existe.
 */
final readonly class CreateSubAccount extends Payload
{
    /**
     * @param array<string, string>|null $metadata
     */
    public function __construct(
        public string $name,
        public string $taxId,
        public ?string $externalId = null,
        public ?array $metadata = null,
    ) {
    }

    public function toArray(): array
    {
        return self::filled([
            'name' => $this->name,
            'taxId' => $this->taxId,
            'externalId' => $this->externalId,
            'metadata' => self::map($this->metadata),
        ]);
    }
}
