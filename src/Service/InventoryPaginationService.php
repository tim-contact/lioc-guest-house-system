<?php

declare(strict_types=1);

namespace App\Service;

/** Paginates an inventory section while keeping its complete totals available. */
final class InventoryPaginationService
{
    /**
     * Clamp invalid or out-of-range pages and return the visible slice.
     *
     * @template T
     * @param list<T> $items
     * @return array{items: list<T>, total: int, page: int, pages: int, start: int, end: int}
     */
    public function paginate(array $items, int $requestedPage, int $pageSize = 10): array
    {
        if ($pageSize < 1) {
            throw new \InvalidArgumentException('Page size must be positive.');
        }

        $total = count($items);
        $pages = max(1, (int) ceil($total / $pageSize));
        $page = max(1, min($requestedPage, $pages));
        $offset = ($page - 1) * $pageSize;

        return [
            'items' => array_slice($items, $offset, $pageSize),
            'total' => $total,
            'page' => $page,
            'pages' => $pages,
            'start' => 0 === $total ? 0 : $offset + 1,
            'end' => min($total, $offset + $pageSize),
        ];
    }
}
