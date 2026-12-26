<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Model;

/**
 * Receita de um período, em centavos. `days` usa a data (`YYYY-MM-DD`) como chave.
 */
final readonly class Revenue extends Model
{
    public ?int $total;

    public ?int $transactions;

    /** @var array<array-key, DailyRevenue> */
    public array $days;

    public function __construct(array $raw)
    {
        parent::__construct($raw);

        $data = new Data($raw);
        $this->total = $data->int('totalRevenue');
        $this->transactions = $data->int('totalTransactions');
        $this->days = array_map(
            static fn (array $day): DailyRevenue => new DailyRevenue($day),
            array_filter($data->map('transactionsPerDay'), is_array(...)),
        );
    }
}
