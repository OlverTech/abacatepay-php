<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Request;

use OlverTech\AbacatePay\Enum\PaymentMethod;

/**
 * Cobrança do checkout transparente: Pix, boleto ou cartão.
 */
interface TransparentRequest
{
    public function method(): PaymentMethod;

    /**
     * Se a documentação garante que repetir o pedido não cria outra cobrança.
     */
    public function isIdempotent(): bool;

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array;
}
