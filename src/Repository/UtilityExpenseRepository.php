<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Subsidiary;
use App\Entity\UtilityExpense;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<UtilityExpense> Queries independent property expenditures. */
final class UtilityExpenseRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry) { parent::__construct($registry, UtilityExpense::class); }

    /** @return list<UtilityExpense> */
    public function findForPeriod(?Subsidiary $property, \DateTimeImmutable $start, \DateTimeImmutable $end, string $search): array
    {
        $qb = $this->createQueryBuilder('e')->addSelect('p')->join('e.subsidiary', 'p')
            ->where('e.expenseDate >= :start AND e.expenseDate <= :end')->setParameter('start', $start)->setParameter('end', $end)
            ->orderBy('e.expenseDate', 'DESC')->addOrderBy('e.id', 'DESC');
        if (null !== $property) { $qb->andWhere('e.subsidiary = :property')->setParameter('property', $property); }
        if ('' !== $search) { $qb->andWhere('e.category LIKE :search OR e.description LIKE :search OR e.payee LIKE :search OR e.reference LIKE :search')->setParameter('search', '%'.$search.'%'); }
        return $qb->getQuery()->getResult();
    }
}
