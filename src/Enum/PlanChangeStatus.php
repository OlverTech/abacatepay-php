<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Enum;

/**
 * Situação de uma troca de plano.
 */
enum PlanChangeStatus: string
{
    case Pending = 'PENDING';
    case Applied = 'APPLIED';
    case Cancelled = 'CANCELLED';
}
