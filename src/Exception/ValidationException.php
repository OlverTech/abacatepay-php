<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Exception;

/**
 * `422`: campo ausente, de tipo errado ou fora do enum. A mensagem diz qual.
 */
final class ValidationException extends ApiException
{
}
