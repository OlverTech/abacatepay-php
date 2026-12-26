<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Enum;

/**
 * Meio de uma transação. O Pix do checkout transparente é `PIX_QRCODE`.
 */
enum TransactionMethod: string
{
    case Pix = 'PIX';
    case PixQrcode = 'PIX_QRCODE';
    case Card = 'CARD';
    case Boleto = 'BOLETO';
    case Ted = 'TED';
    case Internal = 'INTERNAL';
}
