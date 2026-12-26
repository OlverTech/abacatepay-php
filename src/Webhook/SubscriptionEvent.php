<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Webhook;

use DateTimeImmutable;
use OlverTech\AbacatePay\Enum\PlanChangeStatus;
use OlverTech\AbacatePay\Model\Checkout;
use OlverTech\AbacatePay\Model\Data;
use OlverTech\AbacatePay\Model\PayerInformation;
use OlverTech\AbacatePay\Model\PlanChangeItem;
use OlverTech\AbacatePay\Model\Subscription;
use OlverTech\AbacatePay\Model\SubscriptionPayment;
use OlverTech\AbacatePay\Model\WebhookCustomer;

/**
 * Eventos `subscription.*`: contratação, teste, renovação, falha, troca de plano e cancelamento.
 */
final readonly class SubscriptionEvent extends WebhookEvent
{
    public Subscription $subscription;

    public ?WebhookCustomer $customer;

    /** Checkout da contratação, o mesmo em todas as renovações. */
    public ?Checkout $checkout;

    /** Cobrança mais recente da assinatura. */
    public ?SubscriptionPayment $payment;

    public ?PayerInformation $payerInformation;

    /** Só em `subscription.payment_failed`, como os três campos seguintes. */
    public ?string $installmentId;

    public ?int $installmentNumber;

    public ?int $retryNumber;

    /** Só no Pix Automático recusado pelo banco. */
    public ?string $rejectCode;

    /** Só no pedido de troca de plano, como os campos seguintes. */
    public ?string $changeSource;

    public ?string $pendingUpdateId;

    /** @var list<PlanChangeItem> */
    public array $items;

    public ?int $newAmount;

    public ?PlanChangeStatus $status;

    public ?DateTimeImmutable $requestedAt;

    public function __construct(array $payload)
    {
        parent::__construct($payload);

        $data = new Data($this->data);
        $this->subscription = self::required($data->object('subscription', Subscription::class), 'subscription');
        $this->customer = $data->object('customer', WebhookCustomer::class);
        $this->checkout = $data->object('checkout', Checkout::class);
        $this->payment = $data->object('payment', SubscriptionPayment::class);
        $this->payerInformation = $data->object('payerInformation', PayerInformation::class);
        $this->installmentId = $data->string('installmentId');
        $this->installmentNumber = $data->int('installmentNumber');
        $this->retryNumber = $data->int('retryNumber');
        $this->rejectCode = $data->string('rejectCode');
        $this->changeSource = $data->string('changeSource');
        $this->pendingUpdateId = $data->string('pendingUpdateId');
        $this->items = $data->objects('items', PlanChangeItem::class);
        $this->newAmount = $data->int('newAmount');
        $this->status = $data->enum('status', PlanChangeStatus::class);
        $this->requestedAt = $data->date('requestedAt');
    }
}
