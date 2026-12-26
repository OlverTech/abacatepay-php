<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Enum;

/**
 * Categoria de uma movimentação do extrato.
 */
enum MovementCategory: string
{
    case Transaction = 'transaction';
    case Withdrawal = 'withdrawal';
    case Refund = 'refund';
    case Fee = 'fee';
    case Reversal = 'reversal';
}
