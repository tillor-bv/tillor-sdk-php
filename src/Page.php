<?php

declare(strict_types=1);

namespace Tillor;

/**
 * One page of a list. Iterate it for its items; nextPage() loads the next one.
 *
 * @template T
 * @implements \IteratorAggregate<int, T>
 */
final class Page implements \IteratorAggregate, \Countable
{
    /**
     * @param list<T> $items
     * @param (\Closure(int): Page<T>) $load
     */
    public function __construct(
        public readonly array $items,
        public readonly ?int $page,
        public readonly ?int $limit,
        public readonly ?int $total,
        public readonly ?int $pageCount,
        private readonly ?bool $hasNext,
        private readonly ?bool $hasPrevious,
        private readonly ?int $next,
        private readonly ?int $previous,
        private readonly \Closure $load,
    ) {
    }

    public function hasNextPage(): bool
    {
        return $this->hasNext ?? ($this->page !== null && $this->pageCount !== null && $this->page < $this->pageCount);
    }

    public function hasPreviousPage(): bool
    {
        return $this->hasPrevious ?? ($this->page !== null && $this->page > 1);
    }

    /** @return Page<T>|null The next page, or null on the last one. */
    public function nextPage(): ?Page
    {
        return $this->hasNextPage() ? ($this->load)($this->next ?? ($this->page ?? 1) + 1) : null;
    }

    /** @return Page<T>|null The previous page, or null on the first one. */
    public function previousPage(): ?Page
    {
        return $this->hasPreviousPage() ? ($this->load)($this->previous ?? ($this->page ?? 2) - 1) : null;
    }

    /** @return \ArrayIterator<int, T> */
    public function getIterator(): \ArrayIterator
    {
        return new \ArrayIterator($this->items);
    }

    public function count(): int
    {
        return count($this->items);
    }
}
