<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Model;

/**
 * Opção de parcelamento de uma cotação. `total` é o valor que passa no cartão.
 */
final readonly class QuoteInstallment extends Model
{
    public ?int $installmentCount;
    public ?int $installmentAmount;
    public ?int $customerFee;
    public ?int $total;

    public function __construct(array $raw)
    {
        parent::__construct($raw);

        $data = new Data($raw);
        $this->installmentCount = $data->int('installmentCount');
        $this->installmentAmount = $data->int('installmentAmount');
        $this->customerFee = $data->int('customerFee');
        $this->total = $data->int('total');
    }
}
