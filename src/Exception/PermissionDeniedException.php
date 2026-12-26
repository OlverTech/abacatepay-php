<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Exception;

/**
 * A chave existe, mas não tem a permissão da rota (`401 Insufficient permissions` ou `403`).
 */
final class PermissionDeniedException extends AuthenticationException
{
}
