<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Request;

use OlverTech\AbacatePay\Enum\FineType;

/**
 * Multa por atraso do boleto: centésimos de ponto percentual (`200` = 2%) ou centavos.
 */
final readonly class Fine extends Payload
{
    public function __construct(
        public int $value,
        public FineType $type,
    ) {
    }

    public function toArray(): array
    {
        return self::filled([
            'value' => $this->value,
            'type' => $this->type,
        ]);
    }
}
