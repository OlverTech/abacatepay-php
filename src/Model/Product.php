<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Model;

use DateTimeImmutable;
use OlverTech\AbacatePay\Enum\BillingCycle;
use OlverTech\AbacatePay\Enum\ProductStatus;

/**
 * Produto do catálogo. Preço em centavos.
 */
final readonly class Product extends Model
{
    public string $id;
    public ?string $externalId;
    public ?string $name;
    public ?string $description;
    public ?string $imageUrl;
    public ?int $price;
    public ?string $currency;
    public ?ProductStatus $status;
    public ?BillingCycle $cycle;
    public ?bool $hasFile;
    public ?bool $devMode;
    public ?DateTimeImmutable $createdAt;
    public ?DateTimeImmutable $updatedAt;

    public function __construct(array $raw)
    {
        parent::__construct($raw);

        $data = new Data($raw);
        $this->id = $data->requiredString('id');
        $this->externalId = $data->string('externalId');
        $this->name = $data->string('name');
        $this->description = $data->string('description');
        $this->imageUrl = $data->string('imageUrl');
        $this->price = $data->int('price');
        $this->currency = $data->string('currency');
        $this->status = $data->enum('status', ProductStatus::class);
        $this->cycle = $data->enum('cycle', BillingCycle::class);
        $this->hasFile = $data->bool('hasFile');
        $this->devMode = $data->bool('devMode');
        $this->createdAt = $data->date('createdAt');
        $this->updatedAt = $data->date('updatedAt');
    }
}
