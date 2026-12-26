<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay;

use ArrayIterator;
use Closure;
use Countable;
use Generator;
use IteratorAggregate;
use OlverTech\AbacatePay\Model\Model;

/**
 * Página de uma listagem, dos itens mais novos para os mais antigos.
 *
 * @template T of Model
 *
 * @implements IteratorAggregate<int, T>
 */
final readonly class Page implements Countable, IteratorAggregate
{
    /**
     * @param list<T> $items
     * @param string|null $next cursor para `after`
     * @param string|null $previous cursor para `before` (`pagination.before` na API)
     * @param Closure(string): self<T> $fetch
     *
     * @internal
     */
    public function __construct(
        public array $items,
        public bool $hasMore,
        public ?string $next,
        public ?string $previous,
        private Closure $fetch,
    ) {
    }

    /**
     * @return self<T>|null
     */
    public function nextPage(): ?self
    {
        return $this->hasMore && $this->next !== null ? ($this->fetch)($this->next) : null;
    }

    /**
     * Percorre esta página e as seguintes, buscando cada uma só quando precisa.
     *
     * @return Generator<int, T>
     */
    public function all(): Generator
    {
        $page = $this;
        $seen = [];

        while ($page !== null) {
            foreach ($page->items as $item) {
                yield $item;
            }

            // Um cursor repetido faria o laço nunca terminar.
            if ($page->next === null || isset($seen[$page->next])) {
                return;
            }

            $seen[$page->next] = true;
            $page = $page->nextPage();
        }
    }

    /**
     * @return ArrayIterator<int, T>
     */
    public function getIterator(): ArrayIterator
    {
        return new ArrayIterator($this->items);
    }

    public function count(): int
    {
        return count($this->items);
    }
}
