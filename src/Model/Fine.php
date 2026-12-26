<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Model;

use OlverTech\AbacatePay\Enum\FineType;

/**
 * Multa por atraso do boleto.
 */
final readonly class Fine extends Model
{
    public ?int $value;
    public ?FineType $type;

    public function __construct(array $raw)
    {
        parent::__construct($raw);

        $data = new Data($raw);
        $this->value = $data->int('value');
        $this->type = $data->enum('type', FineType::class);
    }
}
