<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Exception;

/**
 * `429`: mais de 100 requisições por segundo na loja. `retryAfter` traz os segundos até a janela recomeçar.
 */
final class RateLimitException extends ApiException
{
}
