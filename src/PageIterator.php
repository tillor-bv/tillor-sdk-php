<?php

declare(strict_types=1);

namespace Tillor;

/**
 * Every item of a list, loading the next page when the current one runs out.
 *
 * @template T
 * @implements \IteratorAggregate<int, T>
 */
final class PageIterator implements \IteratorAggregate
{
    /** @param (\Closure(): Page<T>) $first */
    public function __construct(private readonly \Closure $first)
    {
    }

    /** @return \Generator<int, T> */
    public function getIterator(): \Generator
    {
        for ($page = ($this->first)(); $page !== null; $page = $page->nextPage()) {
            yield from $page->items;
        }
    }

    /**
     * @param int|null $limit Stop after this many items.
     * @return list<T>
     */
    public function toArray(?int $limit = null): array
    {
        $out = [];
        foreach ($this as $item) {
            if ($limit !== null && count($out) >= $limit) {
                break;
            }
            $out[] = $item;
        }
        return $out;
    }
}
