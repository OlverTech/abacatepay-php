<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Request;

/**
 * Juros por atraso do boleto, em centésimos de ponto percentual ao mês (`100` = 1%).
 */
final readonly class Interest extends Payload
{
    public function __construct(
        public int $value,
    ) {
    }

    public function toArray(): array
    {
        return self::filled([
            'value' => $this->value,
        ]);
    }
}
