<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Model;

use DateTimeImmutable;
use OlverTech\AbacatePay\Enum\TransactionMethod;
use OlverTech\AbacatePay\Enum\TransactionStatus;

/**
 * Saque, envio de Pix ou saque de subconta (`tran_...`). A taxa (`platformFee`) sai do `amount`.
 *
 * `method` e `endToEndIdentifier` só são documentados nos webhooks; `subAccountId`, só no saque de subconta.
 */
final readonly class Transaction extends Model
{
    public string $id;
    public ?string $externalId;
    public ?string $subAccountId;
    public ?string $kind;
    public ?TransactionMethod $method;
    public ?TransactionStatus $status;
    public ?int $amount;
    public ?int $platformFee;
    public ?string $receiptUrl;
    public ?string $endToEndIdentifier;
    public ?bool $devMode;
    public ?DateTimeImmutable $createdAt;
    public ?DateTimeImmutable $updatedAt;

    public function __construct(array $raw)
    {
        parent::__construct($raw);

        $data = new Data($raw);
        $this->id = $data->requiredString('id');
        $this->externalId = $data->string('externalId');
        $this->subAccountId = $data->string('subAccountId');
        $this->kind = $data->string('kind');
        $this->method = $data->enum('method', TransactionMethod::class);
        $this->status = $data->enum('status', TransactionStatus::class);
        $this->amount = $data->int('amount');
        $this->platformFee = $data->int('platformFee');
        $this->receiptUrl = $data->string('receiptUrl');
        $this->endToEndIdentifier = $data->string('endToEndIdentifier');
        $this->devMode = $data->bool('devMode');
        $this->createdAt = $data->date('createdAt');
        $this->updatedAt = $data->date('updatedAt');
    }
}
