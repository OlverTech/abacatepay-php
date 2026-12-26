<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Model;

/**
 * Configuração de cartão de um checkout.
 */
final readonly class CardSettings extends Model
{
    public ?int $maxInstallments;
    public ?bool $passFeesToCustomer;

    public function __construct(array $raw)
    {
        parent::__construct($raw);

        $data = new Data($raw);
        $this->maxInstallments = $data->int('maxInstallments');
        $this->passFeesToCustomer = $data->bool('passFeesToCustomer');
    }
}
