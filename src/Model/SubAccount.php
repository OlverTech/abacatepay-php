<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Model;

use DateTimeImmutable;

/**
 * Subconta de um vendedor.
 */
final readonly class SubAccount extends Model
{
    public string $id;

    public ?string $name;

    public ?string $taxId;

    public ?string $externalId;

    public ?SubAccountBalance $balance;

    /** @var array<array-key, mixed> */
    public array $metadata;

    public ?bool $devMode;

    public ?DateTimeImmutable $createdAt;

    public ?DateTimeImmutable $updatedAt;

    public function __construct(array $raw)
    {
        parent::__construct($raw);

        $data = new Data($raw);
        $this->id = $data->requiredString('id');
        $this->name = $data->string('name');
        $this->taxId = $data->string('taxId');
        $this->externalId = $data->string('externalId');
        $this->balance = $data->object('balance', SubAccountBalance::class);
        $this->metadata = $data->map('metadata');
        $this->devMode = $data->bool('devMode');
        $this->createdAt = $data->date('createdAt');
        $this->updatedAt = $data->date('updatedAt');
    }
}
