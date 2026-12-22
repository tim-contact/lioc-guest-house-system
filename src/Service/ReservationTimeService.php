<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Reservation;

/** Compares day-use stays with other reservations using their recorded local times. */
final class ReservationTimeService
{
    /** Same-day bookings need an arrival and a later departure on that date. */
    public function hasValidSameDayTimes(\DateTimeInterface $start, \DateTimeInterface $end, ?\DateTimeInterface $arrival, ?\DateTimeInterface $departure): bool
    {
        if ($start->format('Y-m-d') !== $end->format('Y-m-d')) {
            return $start <= $end;
        }

        return null !== $arrival && null !== $departure && $arrival->format('H:i:s') < $departure->format('H:i:s');
    }

    /**
     * Compare intervals as half-open ranges. Ordinary overnight turnovers retain their
     * existing date-only rule; a day-use stay requires actual times at shared boundaries.
     * Missing historical times conservatively occupy the entire boundary day.
     */
    public function conflicts(
        \DateTimeInterface $start,
        \DateTimeInterface $end,
        ?\DateTimeInterface $arrival,
        ?\DateTimeInterface $departure,
        Reservation $existing,
    ): bool {
        $otherStart = $existing->getStartDate();
        $otherEnd = $existing->getEndDate();
        $dayUse = $start->format('Y-m-d') === $end->format('Y-m-d');
        $otherDayUse = $otherStart->format('Y-m-d') === $otherEnd->format('Y-m-d');

        if (!$dayUse && !$otherDayUse) {
            return $start->format('Y-m-d') < $otherEnd->format('Y-m-d')
                && $end->format('Y-m-d') > $otherStart->format('Y-m-d');
        }

        [$startAt, $endAt] = $this->bounds($start, $end, $arrival, $departure);
        [$otherStartAt, $otherEndAt] = $this->bounds($otherStart, $otherEnd, $existing->getArrivalTime(), $existing->getDepartureTime());

        return $startAt < $otherEndAt && $endAt > $otherStartAt;
    }

    /**
     * Build local datetime boundaries; absent or invalid times conservatively cover
     * the corresponding whole calendar day rather than inventing availability.
     *
     * @return array{\DateTimeImmutable, \DateTimeImmutable}
     */
    public function bounds(\DateTimeInterface $start, \DateTimeInterface $end, ?\DateTimeInterface $arrival, ?\DateTimeInterface $departure): array
    {
        $startAt = \DateTimeImmutable::createFromInterface($start)->setTime(0, 0);
        $endAt = \DateTimeImmutable::createFromInterface($end)->setTime(0, 0);
        if (null !== $arrival) {
            $startAt = $startAt->setTime((int) $arrival->format('H'), (int) $arrival->format('i'), (int) $arrival->format('s'));
        }
        if (null !== $departure) {
            $endAt = $endAt->setTime((int) $departure->format('H'), (int) $departure->format('i'), (int) $departure->format('s'));
        } else {
            $endAt = $endAt->modify('+1 day');
        }
        if ($endAt <= $startAt) {
            return [\DateTimeImmutable::createFromInterface($start)->setTime(0, 0), \DateTimeImmutable::createFromInterface($end)->setTime(0, 0)->modify('+1 day')];
        }

        return [$startAt, $endAt];
    }
}
