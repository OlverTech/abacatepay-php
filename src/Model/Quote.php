<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Model;

/**
 * Cotação de uma cobrança transparente. Valores em centavos.
 */
final readonly class Quote extends Model
{
    public ?int $amount;

    public ?string $coupon;

    public ?int $discount;

    public ?int $amountAfterDiscount;

    /** @var list<QuoteInstallment> */
    public array $installments;

    public function __construct(array $raw)
    {
        parent::__construct($raw);

        $data = new Data($raw);
        $this->amount = $data->int('amount');
        $this->coupon = $data->string('coupon');
        $this->discount = $data->int('discount');
        $this->amountAfterDiscount = $data->int('amountAfterDiscount');
        $this->installments = $data->objects('installments', QuoteInstallment::class);
    }
}
