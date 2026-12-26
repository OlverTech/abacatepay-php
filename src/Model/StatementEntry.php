<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Model;

use DateTimeImmutable;

/**
 * Transação do extrato, com as movimentações que ela gerou.
 */
final readonly class StatementEntry extends Model
{
    public string $id;

    /** @var list<StatementMovement> */
    public array $movements;

    public ?string $currency;

    public ?string $checkoutId;

    public ?string $paymentIntentId;

    public ?string $referenceId;

    public ?StatementCustomer $customer;

    public ?DateTimeImmutable $createdAt;

    public function __construct(array $raw)
    {
        parent::__construct($raw);

        $data = new Data($raw);
        $this->id = $data->requiredString('id');
        $this->movements = $data->objects('movements', StatementMovement::class);
        $this->currency = $data->string('currency');
        $this->checkoutId = $data->string('checkoutId');
        $this->paymentIntentId = $data->string('paymentIntentId');
        $this->referenceId = $data->string('referenceId');
        $this->customer = $data->object('customer', StatementCustomer::class);
        $this->createdAt = $data->date('createdAt');
    }
}
