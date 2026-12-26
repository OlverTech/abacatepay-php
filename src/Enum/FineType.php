<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Enum;

/**
 * Tipo da multa: centésimos de ponto percentual (`200` = 2%) ou centavos.
 */
enum FineType: string
{
    case Percentage = 'PERCENTAGE';
    case Fixed = 'FIXED';
}
