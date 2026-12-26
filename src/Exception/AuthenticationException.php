<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Exception;

/**
 * `401`: chave ausente, inválida, expirada, de outra versão ou usada de um IP não liberado.
 */
class AuthenticationException extends ApiException
{
}
