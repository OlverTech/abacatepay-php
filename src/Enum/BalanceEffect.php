<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Enum;

/**
 * Efeito de uma movimentação no saldo disponível.
 */
enum BalanceEffect: string
{
    case Credit = 'credit';
    case Debit = 'debit';
    case None = 'none';
}
