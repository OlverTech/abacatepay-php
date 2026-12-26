<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Model;

use DateTimeImmutable;

/**
 * Venda contestada numa disputa.
 */
final readonly class DisputedTransaction extends Model
{
    public ?string $id;
    public ?int $amount;
    public ?string $status;
    public ?string $method;
    public ?DateTimeImmutable $createdAt;

    public function __construct(array $raw)
    {
        parent::__construct($raw);

        $data = new Data($raw);
        $this->id = $data->string('id');
        $this->amount = $data->int('amount');
        $this->status = $data->string('status');
        $this->method = $data->string('method');
        $this->createdAt = $data->date('createdAt');
    }
}
