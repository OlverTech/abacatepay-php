<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Enum;

/**
 * Situação de um cupom. As páginas da documentação usam `DISABLED`; o OpenAPI, `INACTIVE` e `EXPIRED`.
 */
enum CouponStatus: string
{
    case Active = 'ACTIVE';
    case Disabled = 'DISABLED';
    case Inactive = 'INACTIVE';
    case Expired = 'EXPIRED';
    case Deleted = 'DELETED';
}
