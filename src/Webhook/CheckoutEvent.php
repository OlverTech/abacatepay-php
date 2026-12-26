<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Webhook;

use OlverTech\AbacatePay\Model\Checkout;
use OlverTech\AbacatePay\Model\Data;
use OlverTech\AbacatePay\Model\PayerInformation;
use OlverTech\AbacatePay\Model\WebhookCustomer;

/**
 * Eventos `checkout.*`: pagamento, reembolso e disputa de checkout, link de pagamento e assinatura.
 */
final readonly class CheckoutEvent extends WebhookEvent
{
    public Checkout $checkout;

    public ?WebhookCustomer $customer;

    public ?PayerInformation $payerInformation;

    /** Só em reembolso e disputa. */
    public ?string $reason;

    public function __construct(array $payload)
    {
        parent::__construct($payload);

        $data = new Data($this->data);
        $this->checkout = self::required($data->object('checkout', Checkout::class), 'checkout');
        $this->customer = $data->object('customer', WebhookCustomer::class);
        $this->payerInformation = $data->object('payerInformation', PayerInformation::class);
        $this->reason = $data->string('reason');
    }
}
