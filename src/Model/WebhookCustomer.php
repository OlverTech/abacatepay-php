<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Model;

/**
 * Cliente num evento de webhook, com CPF ou CNPJ mascarado. Sem cliente, o `id` chega vazio.
 */
final readonly class WebhookCustomer extends Model
{
    public ?string $id;
    public ?string $name;
    public ?string $email;
    public ?string $taxId;

    public function __construct(array $raw)
    {
        parent::__construct($raw);

        $data = new Data($raw);
        $this->id = $data->string('id');
        $this->name = $data->string('name');
        $this->email = $data->string('email');
        $this->taxId = $data->string('taxId');
    }
}
