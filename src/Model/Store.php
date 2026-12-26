<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Model;

/**
 * Loja dona da chave de API.
 */
final readonly class Store extends Model
{
    public string $id;
    public ?string $name;
    public ?StoreBalance $balance;

    public function __construct(array $raw)
    {
        parent::__construct($raw);

        $data = new Data($raw);
        $this->id = $data->requiredString('id');
        $this->name = $data->string('name');
        $this->balance = $data->object('balance', StoreBalance::class);
    }
}
