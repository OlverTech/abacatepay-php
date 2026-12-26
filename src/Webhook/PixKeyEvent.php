<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Webhook;

use OlverTech\AbacatePay\Model\Data;
use OlverTech\AbacatePay\Model\PixKeyPayer;
use OlverTech\AbacatePay\Model\PixKeyPayment;

/**
 * Eventos `pix_key.*`: Pix recebido na chave da conta, sem cobrança.
 */
final readonly class PixKeyEvent extends WebhookEvent
{
    public PixKeyPayment $payment;

    public ?PixKeyPayer $payer;

    /** Só em reembolso. */
    public ?string $reason;

    public function __construct(array $payload)
    {
        parent::__construct($payload);

        $data = new Data($this->data);
        $this->payment = self::required($data->object('pixKey', PixKeyPayment::class), 'pixKey');
        $this->payer = $data->object('payer', PixKeyPayer::class);
        $this->reason = $data->string('reason');
    }
}
