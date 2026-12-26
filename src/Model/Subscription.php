<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Model;

use DateTimeImmutable;
use OlverTech\AbacatePay\Enum\BillingCycle;
use OlverTech\AbacatePay\Enum\CancelPolicy;
use OlverTech\AbacatePay\Enum\PaymentMethod;
use OlverTech\AbacatePay\Enum\SubscriptionStatus;

/**
 * Assinatura (`subs_...`). Só existe depois do primeiro pagamento ou do início do teste grátis.
 */
final readonly class Subscription extends Model
{
    public string $id;

    public ?string $checkoutId;

    public ?string $customerId;

    public ?int $amount;

    public ?string $currency;

    public ?SubscriptionStatus $status;

    public ?PaymentMethod $method;

    public ?BillingCycle $frequency;

    /** @var list<string> */
    public array $coupons;

    public ?int $trialDays;

    public ?DateTimeImmutable $trialEndsAt;

    public ?RetryPolicy $retryPolicy;

    public ?DateTimeImmutable $currentPeriodStart;

    public ?DateTimeImmutable $currentPeriodEnd;

    public ?DateTimeImmutable $nextChargeAt;

    public ?DateTimeImmutable $canceledAt;

    public ?CancelPolicy $cancelPolicy;

    public ?string $cancelledDueTo;

    public ?bool $devMode;

    public ?DateTimeImmutable $createdAt;

    public ?DateTimeImmutable $updatedAt;

    public function __construct(array $raw)
    {
        parent::__construct($raw);

        $data = new Data($raw);
        $this->id = $data->requiredString('id');
        $this->checkoutId = $data->string('checkoutId');
        $this->customerId = $data->string('customerId');
        $this->amount = $data->int('amount');
        $this->currency = $data->string('currency');
        $this->status = $data->enum('status', SubscriptionStatus::class);
        $this->method = $data->enum('method', PaymentMethod::class);
        $this->frequency = $data->enum('frequency', BillingCycle::class);
        $this->coupons = $data->strings('coupons');
        $this->trialDays = $data->int('trialDays');
        $this->trialEndsAt = $data->date('trialEndsAt');
        $this->retryPolicy = $data->object('retryPolicy', RetryPolicy::class);
        $this->currentPeriodStart = $data->date('currentPeriodStart');
        $this->currentPeriodEnd = $data->date('currentPeriodEnd');
        $this->nextChargeAt = $data->date('nextChargeAt');
        $this->canceledAt = $data->date('canceledAt');
        $this->cancelPolicy = $data->enum('cancelPolicy', CancelPolicy::class);
        $this->cancelledDueTo = $data->string('cancelledDueTo');
        $this->devMode = $data->bool('devMode');
        $this->createdAt = $data->date('createdAt');
        $this->updatedAt = $data->date('updatedAt');
    }
}
