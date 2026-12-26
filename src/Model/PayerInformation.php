<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Model;

use OlverTech\AbacatePay\Enum\PaymentMethod;

/**
 * Como e por quem um pagamento foi feito. `payer` vem em Pix e boleto; `card`, em cartão.
 */
final readonly class PayerInformation extends Model
{
    public ?PaymentMethod $method;

    public ?Utm $utms;

    public ?Payer $payer;

    public ?PayerCard $card;

    public function __construct(array $raw)
    {
        parent::__construct($raw);

        $data = new Data($raw);
        $this->method = $data->enum('method', PaymentMethod::class);
        $this->utms = $data->object('utms', Utm::class);
        $this->payer = $data->object('PIX', Payer::class) ?? $data->object('BOLETO', Payer::class);
        $this->card = $data->object('CARD', PayerCard::class);
    }
}
