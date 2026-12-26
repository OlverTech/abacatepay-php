<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Model;

/**
 * Cliente da loja.
 */
final readonly class Customer extends Model
{
    public string $id;

    public ?string $name;

    public ?string $email;

    public ?string $cellphone;

    public ?string $taxId;

    public ?string $country;

    public ?string $zipCode;

    public ?Address $address;

    /** @var array<array-key, mixed> */
    public array $metadata;

    public ?bool $devMode;

    public function __construct(array $raw)
    {
        parent::__construct($raw);

        $data = new Data($raw);
        $this->id = $data->requiredString('id');
        $this->name = $data->string('name');
        $this->email = $data->string('email');
        $this->cellphone = $data->string('cellphone');
        $this->taxId = $data->string('taxId');
        $this->country = $data->string('country');
        $this->zipCode = $data->string('zipCode');
        $this->address = $data->object('address', Address::class);
        $this->metadata = $data->map('metadata');
        $this->devMode = $data->bool('devMode');
    }
}
