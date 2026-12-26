<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Model;

/**
 * Cliente vinculado a uma transação do extrato.
 */
final readonly class StatementCustomer extends Model
{
    public ?string $publicId;
    public ?string $name;
    public ?string $email;
    public ?string $taxId;
    public ?string $cellphone;
    public ?string $zipCode;

    public function __construct(array $raw)
    {
        parent::__construct($raw);

        $data = new Data($raw);
        $this->publicId = $data->string('publicId');
        $this->name = $data->string('name');
        $this->email = $data->string('email');
        $this->taxId = $data->string('taxId');
        $this->cellphone = $data->string('cellphone');
        $this->zipCode = $data->string('zipCode');
    }
}
