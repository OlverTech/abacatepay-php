<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Enum;

/**
 * Tipo de desconto: centésimos de ponto percentual (`1000` = 10%) ou centavos.
 */
enum DiscountKind: string
{
    case Percentage = 'PERCENTAGE';
    case Fixed = 'FIXED';
}
