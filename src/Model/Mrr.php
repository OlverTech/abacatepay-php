<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Model;

/**
 * Receita recorrente mensal da loja, em centavos, e quantidade de assinaturas ativas.
 */
final readonly class Mrr extends Model
{
    public ?int $value;

    public ?string $currency;

    public ?int $activeSubscriptions;

    public function __construct(array $raw)
    {
        parent::__construct($raw);

        $data = new Data($raw);
        $mrr = new Data($data->map('mrr'));
        $this->value = $mrr->int('value');
        $this->currency = $mrr->string('currency');
        $this->activeSubscriptions = (new Data($data->map('totalActiveSubscriptions')))->int('value');
    }
}
