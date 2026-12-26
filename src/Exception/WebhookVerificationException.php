<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Exception;

/**
 * O secret ou a assinatura do webhook não confere. Responda `401` e não processe o evento.
 */
final class WebhookVerificationException extends AbacatePayException
{
}
