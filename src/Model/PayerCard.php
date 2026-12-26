<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Model;

/**
 * Cartão usado no pagamento: só os 4 últimos dígitos e a bandeira.
 */
final readonly class PayerCard extends Model
{
    public ?string $number;
    public ?string $brand;

    public function __construct(array $raw)
    {
        parent::__construct($raw);

        $data = new Data($raw);
        $this->number = $data->string('number');
        $this->brand = $data->string('brand');
    }
}
