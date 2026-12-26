<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Request;

/**
 * Parâmetros de campanha.
 */
final readonly class Utm extends Payload
{
    public function __construct(
        public ?string $source = null,
        public ?string $medium = null,
        public ?string $campaign = null,
        public ?string $term = null,
        public ?string $content = null,
    ) {
    }

    public function toArray(): array
    {
        return self::filled([
            'source' => $this->source,
            'medium' => $this->medium,
            'campaign' => $this->campaign,
            'term' => $this->term,
            'content' => $this->content,
        ]);
    }
}
