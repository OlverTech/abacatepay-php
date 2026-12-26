<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Exception;

/**
 * `400` ou `404`: o pedido está bem formado, mas uma regra de negócio o recusou ou o recurso não existe.
 */
final class BusinessRuleException extends ApiException
{
}
