<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Model;

/**
 * Quem pagou por Pix ou boleto, com documento mascarado.
 */
final readonly class Payer extends Model
{
    public ?string $name;
    public ?string $taxId;
    public ?bool $isSameAsCustomer;

    public function __construct(array $raw)
    {
        parent::__construct($raw);

        $data = new Data($raw);
        $this->name = $data->string('name');
        $this->taxId = $data->string('taxId');
        $this->isSameAsCustomer = $data->bool('isSameAsCustomer');
    }
}
