<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Model;

/**
 * Saldo da loja, em centavos.
 */
final readonly class StoreBalance extends Model
{
    public ?int $available;
    public ?int $pending;
    public ?int $blocked;
    public ?int $processingAnticipation;

    public function __construct(array $raw)
    {
        parent::__construct($raw);

        $data = new Data($raw);
        $this->available = $data->int('available');
        $this->pending = $data->int('pending');
        $this->blocked = $data->int('blocked');
        $this->processingAnticipation = $data->int('processingAnticipation');
    }
}
