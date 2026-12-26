<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Model;

/**
 * Receita de um dia, em centavos, e quantidade de transações.
 */
final readonly class DailyRevenue extends Model
{
    public ?int $amount;

    public ?int $count;

    public function __construct(array $raw)
    {
        parent::__construct($raw);

        $data = new Data($raw);
        $this->amount = $data->int('amount');
        $this->count = $data->int('count');
    }
}
