<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Enum;

/**
 * Ação do registro de uso de uma assinatura.
 */
enum UsageAction: string
{
    case Add = 'add';
    case Subtract = 'subtract';
}
