<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Model;

use DateTimeImmutable;
use OlverTech\AbacatePay\Enum\CheckoutFrequency;
use OlverTech\AbacatePay\Enum\CheckoutStatus;
use OlverTech\AbacatePay\Enum\PaymentMethod;

/**
 * Checkout, link de pagamento ou checkout de assinatura (`bill_...`). Valores em centavos.
 *
 * `platformFee`, `isUpSell` e `utms` só são documentados nos webhooks.
 */
final readonly class Checkout extends Model
{
    public string $id;

    public ?string $externalId;

    public ?string $url;

    public ?int $amount;

    public ?int $paidAmount;

    /** @var list<CheckoutItem> */
    public array $items;

    public ?CheckoutStatus $status;

    public ?CheckoutFrequency $frequency;

    /** @var list<PaymentMethod> */
    public array $methods;

    /** @var list<string> */
    public array $coupons;

    public ?string $customerId;

    public ?string $returnUrl;

    public ?string $completionUrl;

    public ?string $receiptUrl;

    public ?string $upSellProductId;

    public ?int $installmentsCount;

    public ?CardSettings $card;

    public ?PixSettings $pix;

    public ?int $customerFee;

    public ?int $platformFee;

    public ?bool $isUpSell;

    public ?Utm $utms;

    public ?string $dueDate;

    public ?Interest $interest;

    public ?Fine $fine;

    /** @var array<array-key, mixed> */
    public array $metadata;

    public ?bool $devMode;

    public ?DateTimeImmutable $createdAt;

    public ?DateTimeImmutable $updatedAt;

    public function __construct(array $raw)
    {
        parent::__construct($raw);

        $data = new Data($raw);
        $this->id = $data->requiredString('id');
        $this->externalId = $data->string('externalId');
        $this->url = $data->string('url');
        $this->amount = $data->int('amount');
        $this->paidAmount = $data->int('paidAmount');
        $this->items = $data->objects('items', CheckoutItem::class);
        $this->status = $data->enum('status', CheckoutStatus::class);
        $this->frequency = $data->enum('frequency', CheckoutFrequency::class);
        $this->methods = $data->enums('methods', PaymentMethod::class);
        $this->coupons = $data->strings('coupons');
        $this->customerId = $data->string('customerId');
        $this->returnUrl = $data->string('returnUrl');
        $this->completionUrl = $data->string('completionUrl');
        $this->receiptUrl = $data->string('receiptUrl');
        $this->upSellProductId = $data->string('upSellProductId');
        $this->installmentsCount = $data->int('installmentsCount');
        $this->card = $data->object('card', CardSettings::class);
        $this->pix = $data->object('pix', PixSettings::class);
        $this->customerFee = $data->int('customerFee');
        $this->platformFee = $data->int('platformFee');
        $this->isUpSell = $data->bool('isUpSell');
        $this->utms = $data->object('utms', Utm::class);
        $this->dueDate = $data->string('dueDate');
        $this->interest = $data->object('interest', Interest::class);
        $this->fine = $data->object('fine', Fine::class);
        $this->metadata = $data->map('metadata');
        $this->devMode = $data->bool('devMode');
        $this->createdAt = $data->date('createdAt');
        $this->updatedAt = $data->date('updatedAt');
    }
}
