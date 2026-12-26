<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Model;

use DateTimeImmutable;
use OlverTech\AbacatePay\Enum\TransactionStatus;

/**
 * Reembolso, sempre do valor total. `originalId` é o id enviado no pedido.
 */
final readonly class Refund extends Model
{
    public string $id;
    public ?TransactionStatus $status;
    public ?int $amount;
    public ?string $reason;
    public ?string $originalId;
    public ?DateTimeImmutable $createdAt;

    public function __construct(array $raw)
    {
        parent::__construct($raw);

        $data = new Data($raw);
        $this->id = $data->requiredString('id');
        $this->status = $data->enum('status', TransactionStatus::class);
        $this->amount = $data->int('amount');
        $this->reason = $data->string('reason');
        $this->originalId = $data->string('originalId');
        $this->createdAt = $data->date('createdAt');
    }
}
