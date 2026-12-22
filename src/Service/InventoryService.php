<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\InventoryIssue;
use App\Entity\InventoryReturn;
use App\Entity\Appartment;
use App\Entity\InventoryItem;
use App\Entity\InventoryLot;
use App\Entity\Subsidiary;
use App\Entity\User;
use App\Repository\InventoryIssueRepository;
use App\Repository\InventoryItemRepository;
use App\Repository\InventoryLotRepository;
use App\Repository\InventoryReturnRepository;
use Doctrine\DBAL\LockMode;
use Doctrine\ORM\EntityManagerInterface;

/** Records inventory purchases and usage, and derives balances and alerts from those records. */
final class InventoryService
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly InventoryItemRepository $itemRepository,
        private readonly InventoryLotRepository $lotRepository,
        private readonly InventoryIssueRepository $issueRepository,
        private readonly InventoryReturnRepository $returnRepository,
    ) {
    }

    /** Create a catalogue entry shared across guest houses. */
    public function createItem(string $sku, string $name, string $unit, int $reorderLevel, bool $reusable = false, ?string $category = null): InventoryItem
    {
        $item = new InventoryItem($sku, $name, $unit, $reorderLevel);
        $item->setReusable($reusable);
        $item->setCategory($category);
        if (null !== $this->itemRepository->findOneBy(['sku' => $item->getSku()])) {
            throw new \InvalidArgumentException('inventory.error.sku_exists');
        }
        $this->em->persist($item);
        $this->em->flush();

        return $item;
    }

    /** Record a purchase at one property; all cost values use currency minor units. */
    public function recordPurchase(
        InventoryItem $item,
        Subsidiary $subsidiary,
        int $quantity,
        int $unitCostMinor,
        string $currency,
        \DateTimeImmutable $purchasedAt,
        ?\DateTimeImmutable $expiresAt,
        ?string $supplier,
        ?string $reference,
        ?User $actor,
    ): InventoryLot {
        if (!$item->isActive()) {
            throw new \InvalidArgumentException('inventory.error.item_inactive');
        }
        if ($quantity < 1 || $quantity > 1_000_000 || $unitCostMinor < 0 || $unitCostMinor > 1_000_000_000 || $purchasedAt > new \DateTimeImmutable('today')) {
            throw new \InvalidArgumentException('inventory.error.purchase_invalid');
        }
        $lot = new InventoryLot($item, $subsidiary, $quantity, $unitCostMinor, $currency, $purchasedAt, $expiresAt, $supplier, $reference, $actor);
        $this->em->persist($lot);
        $this->em->flush();

        return $lot;
    }

    /** Record existing stock without treating it as a new purchase; null cost means unknown. */
    public function recordOpeningBalance(InventoryItem $item, Subsidiary $subsidiary, int $quantity, ?int $unitCostMinor, string $currency, \DateTimeImmutable $asOf, string $reference, ?User $actor): InventoryLot
    {
        if (!$item->isActive() || $quantity < 1 || $quantity > 1_000_000 || (null !== $unitCostMinor && ($unitCostMinor < 0 || $unitCostMinor > 1_000_000_000)) || $asOf > new \DateTimeImmutable('today') || '' === trim($reference)) {
            throw new \InvalidArgumentException('inventory.error.purchase_invalid');
        }
        $lot = new InventoryLot($item, $subsidiary, $quantity, $unitCostMinor, $currency, $asOf, null, null, $reference, $actor);
        $lot->setOpeningBalance(true);
        $this->em->persist($lot);
        $this->em->flush();
        return $lot;
    }

    /** Consume unexpired stock in expiry-first order without allowing negative balances. */
    public function issueStock(InventoryItem $item, Subsidiary $subsidiary, int $quantity, \DateTimeImmutable $issuedAt, string $reason, ?User $actor, ?Appartment $room = null): void
    {
        if ($quantity < 1 || $quantity > 1_000_000 || '' === trim($reason) || $issuedAt > new \DateTimeImmutable('today')) {
            throw new \InvalidArgumentException('inventory.error.issue_invalid');
        }
        if (null !== $room && $room->getObject()->getId() !== $subsidiary->getId()) {
            throw new \InvalidArgumentException('inventory.error.room_mismatch');
        }
        // Reusable stock can be reissued after return; backdating would corrupt its history.
        if ($item->isReusable() && (null === $room || $issuedAt->format('Y-m-d') !== (new \DateTimeImmutable('today'))->format('Y-m-d'))) {
            throw new \InvalidArgumentException('inventory.error.reusable_today');
        }

        // Locking the item serializes issues of this SKU while remaining lots are computed.
        $this->em->wrapInTransaction(function () use ($item, $subsidiary, $quantity, $issuedAt, $reason, $actor, $room): void {
            $this->em->lock($item, LockMode::PESSIMISTIC_WRITE);
            $lots = $this->lotRepository->findForStock($subsidiary, $item);
            $consumed = $this->consumedForLots($lots);
            usort($lots, static function (InventoryLot $a, InventoryLot $b): int {
                // Lots without expiry follow dated lots; purchase order breaks ties.
                return ($a->getExpiresAt()?->format('Y-m-d') ?? '9999-12-31') <=> ($b->getExpiresAt()?->format('Y-m-d') ?? '9999-12-31')
                    ?: $a->getPurchasedAt() <=> $b->getPurchasedAt()
                    ?: $a->getId() <=> $b->getId();
            });

            $remaining = $quantity;
            foreach ($lots as $lot) {
                if ($lot->getPurchasedAt() > $issuedAt || (null !== $lot->getExpiresAt() && $lot->getExpiresAt() < $issuedAt)) {
                    continue;
                }
                $available = $lot->getQuantity() - ($consumed[$lot->getId()] ?? 0);
                $take = min($available, $remaining);
                if ($take > 0) {
                    $issue = new InventoryIssue($lot, $take, $issuedAt, $reason, $actor);
                    $issue->setRoom($room);
                    $this->em->persist($issue);
                    $remaining -= $take;
                }
                if (0 === $remaining) {
                    break;
                }
            }
            if ($remaining > 0) {
                throw new \InvalidArgumentException('inventory.error.insufficient_stock');
            }
        });
    }

    /** Return a portion of a reusable room issue under the same item lock used for issuing. */
    public function returnStock(InventoryIssue $issue, int $quantity, \DateTimeImmutable $date, ?User $actor): void
    {
        if (!$issue->getLot()->getItem()->isReusable() || null === $issue->getRoom() || $quantity < 1 || $date->format('Y-m-d') !== (new \DateTimeImmutable('today'))->format('Y-m-d') || $date < $issue->getIssuedAt()) {
            throw new \InvalidArgumentException('inventory.error.return_invalid');
        }
        $this->em->wrapInTransaction(function () use ($issue, $quantity, $date, $actor): void {
            $this->em->lock($issue->getLot()->getItem(), LockMode::PESSIMISTIC_WRITE);
            if ($quantity > $issue->getQuantity() - $this->returnRepository->returnedForIssue($issue)) {
                throw new \InvalidArgumentException('inventory.error.return_invalid');
            }
            $this->em->persist(new InventoryReturn($issue, $quantity, $date, $actor));
        });
    }

    /** @return list<array{issue: InventoryIssue, outstanding: int}> */
    public function roomIssues(?Subsidiary $subsidiary): array
    {
        $rows = [];
        foreach ($this->issueRepository->findRoomIssues($subsidiary) as $issue) {
            $rows[] = ['issue' => $issue, 'outstanding' => $issue->getQuantity() - $this->returnRepository->returnedForIssue($issue)];
        }
        return $rows;
    }

    /**
     * Build stock, expiry and period cost summaries for one property or all properties.
     * Expired units count as on-hand but not as usable stock.
     *
     * @return array{rows: list<array{item: InventoryItem, onHand: int, usable: int, low: bool}>, lots: list<array{lot: InventoryLot, remaining: int}>, expiring: list<array{lot: InventoryLot, remaining: int, expired: bool}>, purchases: array<string, int>, usage: array<string, int>, unknownUsageCost: bool}
     */
    public function overview(?Subsidiary $subsidiary, \DateTimeImmutable $today, int $alertDays = 30): array
    {
        if ($alertDays < 0 || $alertDays > 365) {
            throw new \InvalidArgumentException('inventory.error.alert_period_invalid');
        }
        $items = $this->itemRepository->findActive();
        $lots = $this->lotRepository->findForStock($subsidiary);
        $consumed = $this->consumedForLots($lots);
        $rows = [];
        foreach ($items as $item) {
            $rows[$item->getId()] = ['item' => $item, 'onHand' => 0, 'usable' => 0, 'low' => false];
        }
        $expiring = [];
        $lotRows = [];
        $alertEnd = $today->modify(sprintf('+%d days', $alertDays));
        foreach ($lots as $lot) {
            $remaining = max(0, $lot->getQuantity() - ($consumed[$lot->getId()] ?? 0));
            $lotRows[] = ['lot' => $lot, 'remaining' => $remaining];
            $itemId = $lot->getItem()->getId();
            if (0 === $remaining || null === $itemId || !isset($rows[$itemId])) {
                continue;
            }
            $rows[$itemId]['onHand'] += $remaining;
            if (null === $lot->getExpiresAt() || $lot->getExpiresAt() >= $today) {
                $rows[$itemId]['usable'] += $remaining;
            }
            if (null !== $lot->getExpiresAt() && $lot->getExpiresAt() <= $alertEnd) {
                $expiring[] = ['lot' => $lot, 'remaining' => $remaining, 'expired' => $lot->getExpiresAt() < $today];
            }
        }
        foreach ($rows as &$row) {
            $row['low'] = $row['usable'] <= $row['item']->getReorderLevel();
        }
        unset($row);
        usort($expiring, static fn (array $a, array $b): int => $a['lot']->getExpiresAt() <=> $b['lot']->getExpiresAt());
        usort($lotRows, static fn (array $a, array $b): int => $b['lot']->getPurchasedAt() <=> $a['lot']->getPurchasedAt() ?: $b['lot']->getId() <=> $a['lot']->getId());

        $periodStart = $today->modify('first day of this month')->setTime(0, 0);
        $periodEnd = $periodStart->modify('first day of next month');
        $purchases = [];
        foreach ($this->lotRepository->findPurchasedInPeriod($subsidiary, $periodStart, $periodEnd) as $lot) {
            if (!$lot->isOpeningBalance() && null !== $lot->getUnitCostMinor()) {
                $purchases[$lot->getCurrency()] = ($purchases[$lot->getCurrency()] ?? 0) + $lot->getQuantity() * $lot->getUnitCostMinor();
            }
        }
        $usage = [];
        $unknownUsageCost = false;
        foreach ($this->issueRepository->findIssuedInPeriod($subsidiary, $periodStart, $periodEnd) as $issue) {
            $lot = $issue->getLot();
            if ($lot->getItem()->isReusable()) { continue; }
            if (null === $lot->getUnitCostMinor()) { $unknownUsageCost = true; continue; }
            $usage[$lot->getCurrency()] = ($usage[$lot->getCurrency()] ?? 0) + $issue->getQuantity() * $lot->getUnitCostMinor();
        }

        return ['rows' => array_values($rows), 'lots' => $lotRows, 'expiring' => $expiring, 'purchases' => $purchases, 'usage' => $usage, 'unknownUsageCost' => $unknownUsageCost];
    }

    /** @param list<InventoryLot> $lots
     *  @return array<int, int>
     */
    private function consumedForLots(array $lots): array
    {
        $ids = array_values(array_filter(array_map(static fn (InventoryLot $lot): ?int => $lot->getId(), $lots)));

        $consumed = $this->issueRepository->consumedByLotIds($ids);
        foreach ($this->returnRepository->returnedByLotIds($ids) as $id => $returned) {
            $consumed[$id] = ($consumed[$id] ?? 0) - $returned;
        }
        return $consumed;
    }
}
