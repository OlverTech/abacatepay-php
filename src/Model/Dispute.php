<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Model;

use DateTimeImmutable;
use OlverTech\AbacatePay\Enum\DisputeStatus;
use OlverTech\AbacatePay\Enum\TransactionMethod;

/**
 * Disputa de uma venda (MED no Pix ou chargeback no cartão).
 *
 * `transaction`, `chargeId` e `customerId` só vêm na busca de uma disputa, não na listagem.
 */
final readonly class Dispute extends Model
{
    public string $id;

    public ?DisputeStatus $status;

    public ?int $amount;

    public ?string $reason;

    public ?string $reasonLabel;

    public ?TransactionMethod $paymentMethodKind;

    /** @var list<string> */
    public array $attachments;

    public ?bool $canSubmitEvidence;

    public ?DisputedTransaction $transaction;

    public ?string $chargeId;

    public ?string $customerId;

    public ?DateTimeImmutable $expiresAt;

    public ?DateTimeImmutable $createdAt;

    public ?DateTimeImmutable $updatedAt;

    public function __construct(array $raw)
    {
        parent::__construct($raw);

        $data = new Data($raw);
        $this->id = $data->requiredString('id');
        $this->status = $data->enum('status', DisputeStatus::class);
        $this->amount = $data->int('amount');
        $this->reason = $data->string('reason');
        $this->reasonLabel = $data->string('reasonLabel');
        $this->paymentMethodKind = $data->enum('paymentMethodKind', TransactionMethod::class);
        $this->attachments = $data->strings('attachments');
        $this->canSubmitEvidence = $data->bool('canSubmitEvidence');
        $this->transaction = $data->object('transaction', DisputedTransaction::class);
        $this->chargeId = $data->string('chargeId');
        $this->customerId = $data->string('customerId');
        $this->expiresAt = $data->date('expiresAt');
        $this->createdAt = $data->date('createdAt');
        $this->updatedAt = $data->date('updatedAt');
    }
}
