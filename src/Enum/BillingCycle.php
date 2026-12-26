<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Enum;

/**
 * Ciclo de cobrança de um produto de assinatura.
 */
enum BillingCycle: string
{
    case Weekly = 'WEEKLY';
    case Monthly = 'MONTHLY';
    case Quarterly = 'QUARTERLY';
    case Semiannually = 'SEMIANNUALLY';
    case Annually = 'ANNUALLY';
}
