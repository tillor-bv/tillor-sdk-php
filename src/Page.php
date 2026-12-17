<?php

declare(strict_types=1);

namespace Tillor;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Tillor\Internal\ModelArray;

/**
 * One page of a list. Iterate it for its items; nextPage() loads the next one. toArray() and
 * json_encode() give the list response as the API sent it (`items` and `meta`).
 *
 * @template T
 * @implements \IteratorAggregate<int, T>
 */
final class Page implements \IteratorAggregate, \Countable, \JsonSerializable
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
        private readonly ?Parsable $response = null,
    ) {
    }

    /**
     * The list response in the API's JSON shape: `['items' => [...], 'meta' => [...]]`, each item as its
     * toArray() gives it.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        if ($this->response !== null) {
            return ModelArray::toArray($this->response);
        }
        $meta = array_filter([
            'page' => $this->page,
            'limit' => $this->limit,
            'total' => $this->total,
            'pageCount' => $this->pageCount,
            'hasNextPage' => $this->hasNext,
            'hasPreviousPage' => $this->hasPrevious,
            'nextPage' => $this->next,
            'previousPage' => $this->previous,
        ], static fn ($value) => $value !== null);
        return [
            'items' => array_map(static fn ($item) => $item instanceof Parsable ? ModelArray::toArray($item) : $item, $this->items),
            'meta' => $meta,
        ];
    }

    public function jsonSerialize(): mixed
    {
        return $this->response !== null ? ModelArray::toJson($this->response) : $this->toArray();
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
