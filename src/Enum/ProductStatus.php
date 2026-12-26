<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Enum;

/**
 * Situação de um produto. As páginas da documentação usam `ARCHIVED`; o OpenAPI, `INACTIVE`.
 */
enum ProductStatus: string
{
    case Active = 'ACTIVE';
    case Archived = 'ARCHIVED';
    case Inactive = 'INACTIVE';
}
