<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Request;

/**
 * Produto do novo plano de uma assinatura.
 */
final readonly class PlanItem extends Payload
{
    public function __construct(
        public string $productId,
        public int $quantity = 1,
    ) {
    }

    public function toArray(): array
    {
        return self::filled([
            'productId' => $this->productId,
            'quantity' => $this->quantity,
        ]);
    }
}
