<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Exception;

/**
 * Falha de conexão, TLS ou tempo esgotado. Numa escrita, o resultado é desconhecido: a API pode ter recebido e
 * processado o pedido. Consulte antes de repetir.
 */
final class NetworkException extends AbacatePayException
{
}
