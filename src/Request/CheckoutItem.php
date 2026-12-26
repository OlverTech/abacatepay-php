<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Request;

/**
 * Item de um checkout: `id` ou `externalId` do produto e a quantidade.
 */
final readonly class CheckoutItem extends Payload
{
    public function __construct(
        public string $id,
        public int $quantity = 1,
    ) {
    }

    public function toArray(): array
    {
        return self::filled([
            'id' => $this->id,
            'quantity' => $this->quantity,
        ]);
    }
}
