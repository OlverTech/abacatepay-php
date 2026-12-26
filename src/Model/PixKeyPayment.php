<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Model;

use DateTimeImmutable;
use OlverTech\AbacatePay\Enum\TransactionStatus;

/**
 * Pix recebido na chave da conta. O líquido é `amount - fee`.
 */
final readonly class PixKeyPayment extends Model
{
    public string $id;
    public ?int $amount;
    public ?int $fee;
    public ?TransactionStatus $status;
    public ?string $endToEndId;
    public ?string $receiptUrl;
    public ?DateTimeImmutable $createdAt;

    public function __construct(array $raw)
    {
        parent::__construct($raw);

        $data = new Data($raw);
        $this->id = $data->requiredString('id');
        $this->amount = $data->int('amount');
        $this->fee = $data->int('fee');
        $this->status = $data->enum('status', TransactionStatus::class);
        $this->endToEndId = $data->string('endToEndId');
        $this->receiptUrl = $data->string('receiptUrl');
        $this->createdAt = $data->date('createdAt');
    }
}
