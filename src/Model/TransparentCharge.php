<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Model;

use DateTimeImmutable;
use OlverTech\AbacatePay\Enum\ChargeStatus;

/**
 * Cobrança do checkout transparente (Pix, boleto ou cartão). Valores em centavos.
 *
 * `barCode` é o código de barras e `identificationNumber`, a linha digitável do boleto. `cardToken` cobra o
 * mesmo cartão de novo: guarde-o como segredo e nunca o escreva em log.
 */
final readonly class TransparentCharge extends Model
{
    public string $id;

    public ?string $externalId;

    public ?int $amount;

    public ?int $paidAmount;

    public ?string $currency;

    public ?ChargeStatus $status;

    public ?string $brCode;

    public ?string $brCodeBase64;

    public ?string $barCode;

    public ?string $identificationNumber;

    public ?string $url;

    public ?int $platformFee;

    public ?int $customerFee;

    public ?Interest $interest;

    public ?Fine $fine;

    public ?string $receiptUrl;

    public ?string $customerId;

    public ?string $cardToken;

    public ?string $brand;

    public ?string $lastFour;

    public ?int $installmentCount;

    public ?int $installmentAmount;

    public ?int $installmentNumber;

    public ?string $installmentGroupId;

    /** @var array<array-key, mixed> */
    public array $metadata;

    public ?bool $devMode;

    public ?DateTimeImmutable $expiresAt;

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
        $this->currency = $data->string('currency');
        $this->status = $data->enum('status', ChargeStatus::class);
        $this->brCode = $data->string('brCode');
        $this->brCodeBase64 = $data->string('brCodeBase64');
        $this->barCode = $data->string('barCode');
        $this->identificationNumber = $data->string('identificationNumber');
        $this->url = $data->string('url');
        $this->platformFee = $data->int('platformFee');
        $this->customerFee = $data->int('customerFee');
        $this->interest = $data->object('interest', Interest::class);
        $this->fine = $data->object('fine', Fine::class);
        $this->receiptUrl = $data->string('receiptUrl');
        $this->customerId = $data->string('customerId');
        $this->cardToken = $data->string('cardToken');
        $this->brand = $data->string('brand');
        $this->lastFour = $data->string('lastFour');
        $this->installmentCount = $data->int('installmentCount');
        $this->installmentAmount = $data->int('installmentAmount');
        $this->installmentNumber = $data->int('installmentNumber');
        $this->installmentGroupId = $data->string('installmentGroupId');
        $this->metadata = $data->map('metadata');
        $this->devMode = $data->bool('devMode');
        $this->expiresAt = $data->date('expiresAt');
        $this->createdAt = $data->date('createdAt');
        $this->updatedAt = $data->date('updatedAt');
    }
}
