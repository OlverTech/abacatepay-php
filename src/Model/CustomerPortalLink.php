<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Model;

use DateTimeImmutable;

/**
 * Link do portal do cliente.
 */
final readonly class CustomerPortalLink extends Model
{
    public string $id;
    public ?string $url;
    public ?string $customerId;
    public ?string $checkoutId;
    public ?bool $devMode;
    public ?DateTimeImmutable $createdAt;

    public function __construct(array $raw)
    {
        parent::__construct($raw);

        $data = new Data($raw);
        $this->id = $data->requiredString('id');
        $this->url = $data->string('url');
        $this->customerId = $data->string('customerId');
        $this->checkoutId = $data->string('checkoutId');
        $this->devMode = $data->bool('devMode');
        $this->createdAt = $data->date('createdAt');
    }
}
