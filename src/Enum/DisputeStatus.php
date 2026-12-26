<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Enum;

/**
 * Situação de uma disputa. `ACCEPTED` é ganha e `REJECTED` é perdida, do ponto de vista da loja.
 */
enum DisputeStatus: string
{
    case Pending = 'PENDING';
    case Accepted = 'ACCEPTED';
    case Rejected = 'REJECTED';
    case Expired = 'EXPIRED';
}
