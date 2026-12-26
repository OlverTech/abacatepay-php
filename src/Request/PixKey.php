<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Request;

use OlverTech\AbacatePay\Enum\PixKeyType;

/**
 * Chave Pix de destino.
 */
final readonly class PixKey extends Payload
{
    public function __construct(
        public string $key,
        public PixKeyType $type,
    ) {
    }

    public function toArray(): array
    {
        return self::filled([
            'key' => $this->key,
            'type' => $this->type,
        ]);
    }
}
