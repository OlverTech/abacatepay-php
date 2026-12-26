<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Webhook;

use OlverTech\AbacatePay\Model\Data;
use OlverTech\AbacatePay\Model\PayerInformation;
use OlverTech\AbacatePay\Model\TransparentCharge;
use OlverTech\AbacatePay\Model\WebhookCustomer;

/**
 * Eventos `transparent.*`: pagamento, reembolso e disputa do checkout transparente.
 */
final readonly class TransparentEvent extends WebhookEvent
{
    public TransparentCharge $charge;

    public ?WebhookCustomer $customer;

    public ?PayerInformation $payerInformation;

    /** Só em reembolso e disputa. */
    public ?string $reason;

    public function __construct(array $payload)
    {
        parent::__construct($payload);

        $data = new Data($this->data);
        $this->charge = self::required($data->object('transparent', TransparentCharge::class), 'transparent');
        $this->customer = $data->object('customer', WebhookCustomer::class);
        $this->payerInformation = $data->object('payerInformation', PayerInformation::class);
        $this->reason = $data->string('reason');
    }
}
