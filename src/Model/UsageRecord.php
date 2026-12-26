<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Model;

use DateTimeImmutable;
use OlverTech\AbacatePay\Enum\UsageAction;

/**
 * Registro de uso de uma assinatura.
 */
final readonly class UsageRecord extends Model
{
    public string $id;
    public ?string $subscriptionId;
    public ?string $productId;
    public ?int $units;
    public ?int $unitPrice;
    public ?UsageAction $action;
    public ?int $installmentNumber;
    public ?DateTimeImmutable $recordedAt;

    public function __construct(array $raw)
    {
        parent::__construct($raw);

        $data = new Data($raw);
        $this->id = $data->requiredString('id');
        $this->subscriptionId = $data->string('subscriptionId');
        $this->productId = $data->string('productId');
        $this->units = $data->int('units');
        $this->unitPrice = $data->int('unitPrice');
        $this->action = $data->enum('action', UsageAction::class);
        $this->installmentNumber = $data->int('installmentNumber');
        $this->recordedAt = $data->date('recordedAt');
    }
}
