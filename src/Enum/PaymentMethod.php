<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Enum;

/**
 * Forma de pagamento. `APPLE_PAY` e `GOOGLE_PAY` só valem em checkout e link de pagamento.
 */
enum PaymentMethod: string
{
    case Pix = 'PIX';
    case Card = 'CARD';
    case Boleto = 'BOLETO';
    case ApplePay = 'APPLE_PAY';
    case GooglePay = 'GOOGLE_PAY';
}
