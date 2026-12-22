<?php

declare(strict_types=1);

namespace App\Tests\Unit;

use App\Service\InventoryPaginationService;
use PHPUnit\Framework\TestCase;

/** Verifies that inventory page slices preserve all records and clamp invalid pages. */
final class InventoryPaginationServiceTest extends TestCase
{
    public function testPaginationReturnsTheRequestedSliceAndRange(): void
    {
        $page = (new InventoryPaginationService())->paginate(range(1, 22), 2);

        self::assertSame(range(11, 20), $page['items']);
        self::assertSame([22, 2, 3, 11, 20], [$page['total'], $page['page'], $page['pages'], $page['start'], $page['end']]);
    }

    public function testEmptyAndOutOfRangePagesAreClamped(): void
    {
        $service = new InventoryPaginationService();
        self::assertSame(['items' => [], 'total' => 0, 'page' => 1, 'pages' => 1, 'start' => 0, 'end' => 0], $service->paginate([], -5));
        $page = $service->paginate(range(1, 22), 999);
        self::assertSame([21, 22], $page['items']);
        self::assertSame(3, $page['page']);
    }
}
