<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Request;

/**
 * Endereço do cliente. `state` é a UF, com 2 letras.
 */
final readonly class Address extends Payload
{
    public function __construct(
        public string $zipCode,
        public string $street,
        public string $number,
        public string $neighborhood,
        public string $city,
        public string $state,
        public ?string $complement = null,
    ) {
    }

    public function toArray(): array
    {
        return self::filled([
            'zipCode' => $this->zipCode,
            'street' => $this->street,
            'number' => $this->number,
            'neighborhood' => $this->neighborhood,
            'city' => $this->city,
            'state' => $this->state,
            'complement' => $this->complement,
        ]);
    }
}
