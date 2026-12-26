<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Enum;

/**
 * Tipo da chave Pix. `BR_CODE` é o Pix Copia e Cola estático.
 */
enum PixKeyType: string
{
    case Cpf = 'CPF';
    case Cnpj = 'CNPJ';
    case Phone = 'PHONE';
    case Email = 'EMAIL';
    case Random = 'RANDOM';
    case BrCode = 'BR_CODE';
}
