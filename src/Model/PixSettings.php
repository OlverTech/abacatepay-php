<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Model;

/**
 * Configuração de Pix de um checkout.
 */
final readonly class PixSettings extends Model
{
    public ?PixDiscount $discount;

    public function __construct(array $raw)
    {
        parent::__construct($raw);

        $data = new Data($raw);
        $this->discount = $data->object('discount', PixDiscount::class);
    }
}
