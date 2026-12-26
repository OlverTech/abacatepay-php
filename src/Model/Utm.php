<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Model;

/**
 * Parâmetros de campanha.
 */
final readonly class Utm extends Model
{
    public ?string $source;
    public ?string $medium;
    public ?string $campaign;
    public ?string $term;
    public ?string $content;

    public function __construct(array $raw)
    {
        parent::__construct($raw);

        $data = new Data($raw);
        $this->source = $data->string('source');
        $this->medium = $data->string('medium');
        $this->campaign = $data->string('campaign');
        $this->term = $data->string('term');
        $this->content = $data->string('content');
    }
}
