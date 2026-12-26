<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Model;

/**
 * Juros por atraso do boleto, em centésimos de ponto percentual ao mês.
 */
final readonly class Interest extends Model
{
    public ?int $value;

    public function __construct(array $raw)
    {
        parent::__construct($raw);

        $data = new Data($raw);
        $this->value = $data->int('value');
    }
}
