<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Enum;

/**
 * Situação de uma cobrança do checkout transparente. No cartão, a venda aprovada chega como `APPROVED`.
 */
enum ChargeStatus: string
{
    case Pending = 'PENDING';
    case Expired = 'EXPIRED';
    case Cancelled = 'CANCELLED';
    case Paid = 'PAID';
    case UnderDispute = 'UNDER_DISPUTE';
    case Refunded = 'REFUNDED';
    case Redeemed = 'REDEEMED';
    case Approved = 'APPROVED';
    case Failed = 'FAILED';
}
