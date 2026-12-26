<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Request;

use DateTimeInterface;

/**
 * Paginação por cursor e filtro por data de criação, no fuso de São Paulo.
 */
final readonly class PageQuery extends Payload
{
    /**
     * @param int|null $limit de 1 a 100; a API usa 100 quando não vem
     */
    public function __construct(
        public ?int $limit = null,
        public ?string $after = null,
        public ?string $before = null,
        public ?DateTimeInterface $startDate = null,
        public ?DateTimeInterface $endDate = null,
    ) {
    }

    public function toArray(): array
    {
        return self::filled([
            'limit' => $this->limit,
            'after' => $this->after,
            'before' => $this->before,
            'startDate' => $this->startDate?->format('Y-m-d'),
            'endDate' => $this->endDate?->format('Y-m-d'),
        ]);
    }
}
