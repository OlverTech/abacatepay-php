<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Enum;

/**
 * Momento em que o cancelamento de uma assinatura passa a valer.
 */
enum CancelPolicy: string
{
    case Now = 'NOW';
    case NextCycle = 'NEXT_CYCLE';
}
