<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Model;

/**
 * Endereço de um cliente.
 */
final readonly class Address extends Model
{
    public ?string $zipCode;
    public ?string $street;
    public ?string $number;
    public ?string $neighborhood;
    public ?string $city;
    public ?string $state;
    public ?string $complement;

    public function __construct(array $raw)
    {
        parent::__construct($raw);

        $data = new Data($raw);
        $this->zipCode = $data->string('zipCode');
        $this->street = $data->string('street');
        $this->number = $data->string('number');
        $this->neighborhood = $data->string('neighborhood');
        $this->city = $data->string('city');
        $this->state = $data->string('state');
        $this->complement = $data->string('complement');
    }
}
