<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Model;

use DateTimeImmutable;
use OlverTech\AbacatePay\Enum\ChargeStatus;
use OlverTech\AbacatePay\Enum\PaymentMethod;

/**
 * Cobrança mais recente de uma assinatura.
 */
final readonly class SubscriptionPayment extends Model
{
    public string $id;

    public ?string $externalId;

    public ?int $amount;

    public ?int $paidAmount;

    public ?int $platformFee;

    public ?ChargeStatus $status;

    /** @var list<PaymentMethod> */
    public array $methods;

    public ?string $receiptUrl;

    /** @var array<array-key, mixed> */
    public array $metadata;

    public ?DateTimeImmutable $createdAt;

    public ?DateTimeImmutable $updatedAt;

    public function __construct(array $raw)
    {
        parent::__construct($raw);

        $data = new Data($raw);
        $this->id = $data->requiredString('id');
        $this->externalId = $data->string('externalId');
        $this->amount = $data->int('amount');
        $this->paidAmount = $data->int('paidAmount');
        $this->platformFee = $data->int('platformFee');
        $this->status = $data->enum('status', ChargeStatus::class);
        $this->methods = $data->enums('methods', PaymentMethod::class);
        $this->receiptUrl = $data->string('receiptUrl');
        $this->metadata = $data->map('metadata');
        $this->createdAt = $data->date('createdAt');
        $this->updatedAt = $data->date('updatedAt');
    }
}
