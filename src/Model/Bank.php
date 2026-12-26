<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Model;

/**
 * Banco de quem pagou.
 */
final readonly class Bank extends Model
{
    public ?string $ispb;
    public ?string $name;

    public function __construct(array $raw)
    {
        parent::__construct($raw);

        $data = new Data($raw);
        $this->ispb = $data->string('ispb');
        $this->name = $data->string('name');
    }
}
