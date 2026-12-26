<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Exception;

/**
 * `5xx`: erro interno da AbacatePay. Numa escrita, o resultado é desconhecido: consulte antes de repetir.
 */
final class ServerException extends ApiException
{
}
