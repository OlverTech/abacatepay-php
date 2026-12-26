<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Enum;

/**
 * Situação de uma transação de saldo (saque, envio de Pix, reembolso ou extrato).
 */
enum TransactionStatus: string
{
    case Pending = 'PENDING';
    case Approved = 'APPROVED';
    case Expired = 'EXPIRED';
    case Cancelled = 'CANCELLED';
    case Complete = 'COMPLETE';
    case Refunded = 'REFUNDED';
    case Redeemed = 'REDEEMED';
    case UnderDispute = 'UNDER_DISPUTE';
    case Failed = 'FAILED';
}
