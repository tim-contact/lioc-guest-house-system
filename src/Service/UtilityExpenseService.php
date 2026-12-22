<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\UtilityExpense;
use Doctrine\ORM\EntityManagerInterface;

/** Persists and totals utility and property service expenses independently of inventory. */
final class UtilityExpenseService
{
    public function __construct(private readonly EntityManagerInterface $em) {}

    /** Save a validated expense entry. */
    public function record(UtilityExpense $expense): void { $this->em->persist($expense); $this->em->flush(); }

    /**
     * Totals in minor units by currency.
     *
     * @param list<UtilityExpense> $expenses
     * @return array<string, int>
     */
    public function totals(array $expenses): array
    {
        $totals = [];
        foreach ($expenses as $expense) { $totals[$expense->getCurrency()] = ($totals[$expense->getCurrency()] ?? 0) + $expense->getAmountMinor(); }
        return $totals;
    }
}
