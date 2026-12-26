<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Model;

/**
 * Item de um checkout.
 */
final readonly class CheckoutItem extends Model
{
    public string $id;
    public ?int $quantity;

    public function __construct(array $raw)
    {
        parent::__construct($raw);

        $data = new Data($raw);
        $this->id = $data->requiredString('id');
        $this->quantity = $data->int('quantity');
    }
}
