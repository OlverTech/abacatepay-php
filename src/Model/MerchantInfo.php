<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Model;

use DateTimeImmutable;

/**
 * Dados públicos da loja (Public MRR).
 */
final readonly class MerchantInfo extends Model
{
    public string $id;
    public ?string $name;
    public ?string $website;
    public ?string $country;
    public ?DateTimeImmutable $createdAt;

    public function __construct(array $raw)
    {
        parent::__construct($raw);

        $data = new Data($raw);
        $this->id = $data->requiredString('id');
        $this->name = $data->string('name');
        $this->website = $data->string('website');
        $this->country = $data->string('country');
        $this->createdAt = $data->date('createdAt');
    }
}
