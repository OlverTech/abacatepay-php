<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Enum;

/**
 * Situação de um checkout. `ACTIVE` só aparece em link de pagamento.
 */
enum CheckoutStatus: string
{
    case Pending = 'PENDING';
    case Active = 'ACTIVE';
    case Expired = 'EXPIRED';
    case Cancelled = 'CANCELLED';
    case Paid = 'PAID';
    case UnderDispute = 'UNDER_DISPUTE';
    case Refunded = 'REFUNDED';
    case Redeemed = 'REDEEMED';
}
