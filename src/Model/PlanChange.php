<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Model;

use DateTimeImmutable;
use OlverTech\AbacatePay\Enum\PlanChangeStatus;

/**
 * Troca de plano pendente de uma assinatura.
 */
final readonly class PlanChange extends Model
{
    public string $id;
    public ?string $subscriptionId;
    public ?PlanChangeStatus $status;
    public ?string $productId;
    public ?int $quantity;
    public ?int $newAmount;
    public ?DateTimeImmutable $requestedAt;

    public function __construct(array $raw)
    {
        parent::__construct($raw);

        $data = new Data($raw);
        $this->id = $data->requiredString('id');
        $this->subscriptionId = $data->string('subscriptionId');
        $this->status = $data->enum('status', PlanChangeStatus::class);
        $this->productId = $data->string('productId');
        $this->quantity = $data->int('quantity');
        $this->newAmount = $data->int('newAmount');
        $this->requestedAt = $data->date('requestedAt');
    }
}
