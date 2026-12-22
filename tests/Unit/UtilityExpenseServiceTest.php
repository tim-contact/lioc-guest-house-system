<?php

declare(strict_types=1);

namespace App\Tests\Unit;

use App\Entity\Subsidiary;
use App\Entity\UtilityExpense;
use App\Service\UtilityExpenseService;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\TestCase;

/** Covers expenditure amounts and currency-specific totals. */
final class UtilityExpenseServiceTest extends TestCase
{
    public function testTotalsKeepCurrenciesSeparate(): void
    {
        $service = new UtilityExpenseService($this->createStub(EntityManagerInterface::class));
        $property = new Subsidiary();
        $date = new \DateTimeImmutable('today');
        $make = static fn (int $amount, string $currency): UtilityExpense => new UtilityExpense($property, $date, 'Utilities', 'Bill', $amount, $currency, null, null, null);
        self::assertSame(['LKR' => 1500, 'USD' => 200], $service->totals([$make(1000, 'LKR'), $make(200, 'USD'), $make(500, 'LKR')]));
    }

    public function testExpenseRejectsInvalidCurrency(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new UtilityExpense(new Subsidiary(), new \DateTimeImmutable('today'), 'Water', 'Bill', 100, 'XX', null, null, null);
    }
}
