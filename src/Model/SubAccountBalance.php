<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Model;

/**
 * Saldo de uma subconta, em centavos.
 */
final readonly class SubAccountBalance extends Model
{
    public ?int $available;
    public ?int $blocked;

    public function __construct(array $raw)
    {
        parent::__construct($raw);

        $data = new Data($raw);
        $this->available = $data->int('available');
        $this->blocked = $data->int('blocked');
    }
}
