<?php

declare(strict_types=1);

namespace App\Tests\Unit;

use App\Entity\Reservation;
use App\Service\ReservationTimeService;
use PHPUnit\Framework\TestCase;

/** Covers day-use boundaries and conservative handling of missing times. */
final class ReservationTimeServiceTest extends TestCase
{
    public function testSameDayRequiresTwoOrderedTimes(): void
    {
        $service = new ReservationTimeService();
        $day = new \DateTimeImmutable('2026-12-23');
        self::assertFalse($service->hasValidSameDayTimes($day, $day, null, null));
        self::assertFalse($service->hasValidSameDayTimes($day, $day, new \DateTimeImmutable('12:00'), new \DateTimeImmutable('12:00')));
        self::assertFalse($service->hasValidSameDayTimes($day, $day, new \DateTimeImmutable('16:00'), new \DateTimeImmutable('12:00')));
        self::assertTrue($service->hasValidSameDayTimes($day, $day, new \DateTimeImmutable('09:00'), new \DateTimeImmutable('12:00')));
    }

    public function testSameDayBookingsCanTouchButCannotOverlap(): void
    {
        $service = new ReservationTimeService();
        $day = new \DateTimeImmutable('2026-12-23');
        $existing = $this->reservation('2026-12-23', '2026-12-23', '09:00', '12:00');
        self::assertFalse($service->conflicts($day, $day, new \DateTimeImmutable('12:00'), new \DateTimeImmutable('15:00'), $existing));
        self::assertTrue($service->conflicts($day, $day, new \DateTimeImmutable('11:59'), new \DateTimeImmutable('15:00'), $existing));
    }

    public function testMissingHistoricalTimePreventsUnsafeSameDayReuse(): void
    {
        $service = new ReservationTimeService();
        $day = new \DateTimeImmutable('2026-12-23');
        $existing = $this->reservation('2026-12-22', '2026-12-23', null, null);
        self::assertTrue($service->conflicts($day, $day, new \DateTimeImmutable('15:00'), new \DateTimeImmutable('18:00'), $existing));
        $existing->setDepartureTime(new \DateTime('10:00'));
        self::assertFalse($service->conflicts($day, $day, new \DateTimeImmutable('15:00'), new \DateTimeImmutable('18:00'), $existing));
    }

    public function testOvernightTurnoverRetainsExistingDateRule(): void
    {
        $service = new ReservationTimeService();
        $existing = $this->reservation('2026-12-21', '2026-12-23', null, null);
        self::assertFalse($service->conflicts(new \DateTimeImmutable('2026-12-23'), new \DateTimeImmutable('2026-12-24'), null, null, $existing));
    }

    private function reservation(string $start, string $end, ?string $arrival, ?string $departure): Reservation
    {
        $reservation = new Reservation();
        $reservation->setStartDate(new \DateTime($start));
        $reservation->setEndDate(new \DateTime($end));
        $reservation->setArrivalTime(null === $arrival ? null : new \DateTime($arrival));
        $reservation->setDepartureTime(null === $departure ? null : new \DateTime($departure));
        return $reservation;
    }
}
