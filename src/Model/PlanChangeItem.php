<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Model;

/**
 * Produto do novo plano num evento de troca.
 */
final readonly class PlanChangeItem extends Model
{
    public ?string $productId;
    public ?int $quantity;
    public ?int $newAmount;

    public function __construct(array $raw)
    {
        parent::__construct($raw);

        $data = new Data($raw);
        $this->productId = $data->string('productId');
        $this->quantity = $data->int('quantity');
        $this->newAmount = $data->int('newAmount');
    }
}
