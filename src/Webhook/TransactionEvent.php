<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Webhook;

use OlverTech\AbacatePay\Model\Data;
use OlverTech\AbacatePay\Model\Transaction;

/**
 * Eventos `payout.*` (saque para a loja) e `transfer.*` (Pix enviado a terceiros).
 */
final readonly class TransactionEvent extends WebhookEvent
{
    public Transaction $transaction;

    public function __construct(array $payload)
    {
        parent::__construct($payload);

        $data = new Data($this->data);
        $this->transaction = self::required(
            $data->object('withdraw', Transaction::class) ?? $data->object('transfer', Transaction::class),
            'withdraw ou transfer',
        );
    }
}
