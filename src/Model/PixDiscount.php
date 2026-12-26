<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Model;

use OlverTech\AbacatePay\Enum\DiscountKind;

/**
 * Desconto para quem paga com Pix.
 */
final readonly class PixDiscount extends Model
{
    public ?DiscountKind $kind;
    public ?int $value;
    public ?bool $stackWithCoupons;

    public function __construct(array $raw)
    {
        parent::__construct($raw);

        $data = new Data($raw);
        $this->kind = $data->enum('kind', DiscountKind::class);
        $this->value = $data->int('value');
        $this->stackWithCoupons = $data->bool('stackWithCoupons');
    }
}
