<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Exception;

/**
 * A resposta ou o evento não tem o formato documentado. Numa escrita, a operação pode ter sido concluída.
 */
final class UnexpectedResponseException extends AbacatePayException
{
}
