<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\InventoryIssue;
use App\Entity\InventoryReturn;
use App\Entity\Subsidiary;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<InventoryReturn> */
class InventoryReturnRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry) { parent::__construct($registry, InventoryReturn::class); }

    /**
     * Returned quantities keyed by lot.
     *
     * @param list<int> $lotIds
     * @return array<int, int>
     */
    public function returnedByLotIds(array $lotIds): array
    {
        if ([] === $lotIds) { return []; }
        $rows = $this->createQueryBuilder('r')->select('IDENTITY(i.lot) AS lotId', 'SUM(r.quantity) AS total')
            ->join('r.issue', 'i')->where('IDENTITY(i.lot) IN (:ids)')->setParameter('ids', $lotIds)
            ->groupBy('i.lot')->getQuery()->getArrayResult();
        $result = [];
        foreach ($rows as $row) { $result[(int) $row['lotId']] = (int) $row['total']; }
        return $result;
    }

    /** Total previously returned against a single issue. */
    public function returnedForIssue(InventoryIssue $issue): int
    {
        return (int) $this->createQueryBuilder('r')->select('COALESCE(SUM(r.quantity), 0)')
            ->where('r.issue = :issue')->setParameter('issue', $issue)->getQuery()->getSingleScalarResult();
    }

    /** @return list<InventoryReturn> Return history for the selected property. */
    public function findForProperty(?Subsidiary $property): array
    {
        $qb = $this->createQueryBuilder('r')->addSelect('i', 'lot', 'item', 'room', 'property')
            ->join('r.issue', 'i')->join('i.lot', 'lot')->join('lot.item', 'item')
            ->join('lot.subsidiary', 'property')->join('i.room', 'room')
            ->orderBy('r.returnedAt', 'DESC')->addOrderBy('r.id', 'DESC');
        if (null !== $property) { $qb->andWhere('lot.subsidiary = :property')->setParameter('property', $property); }
        return $qb->getQuery()->getResult();
    }
}
