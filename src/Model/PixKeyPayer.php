<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Model;

/**
 * Quem enviou um Pix para a chave da conta, com documento mascarado.
 */
final readonly class PixKeyPayer extends Model
{
    public ?string $name;
    public ?string $taxId;
    public ?Bank $bank;

    public function __construct(array $raw)
    {
        parent::__construct($raw);

        $data = new Data($raw);
        $this->name = $data->string('name');
        $this->taxId = $data->string('taxId');
        $this->bank = $data->object('bank', Bank::class);
    }
}
