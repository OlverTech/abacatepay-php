<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Request;

use OlverTech\AbacatePay\Enum\DiscountKind;

/**
 * Desconto para quem paga com Pix: centésimos de ponto percentual (`500` = 5%) ou centavos.
 */
final readonly class PixDiscount extends Payload
{
    public function __construct(
        public DiscountKind $kind,
        public int $value,
        public bool $stackWithCoupons,
    ) {
    }

    public function toArray(): array
    {
        return self::filled([
            'kind' => $this->kind,
            'value' => $this->value,
            'stackWithCoupons' => $this->stackWithCoupons,
        ]);
    }
}
