<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Subsidiary;
use App\Entity\User;
use App\Entity\UtilityExpense;
use App\Repository\SubsidiaryRepository;
use App\Repository\UtilityExpenseRepository;
use App\Service\UtilityExpenseService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Contracts\Translation\TranslatorInterface;

/** Utility and property services expenditure register for cash journal users. */
#[Route('/operations/utilities')]
#[IsGranted('ROLE_CASHJOURNAL')]
final class UtilityExpenseController extends AbstractController
{
    #[Route('', name: 'operations.utilities', methods: ['GET'])]
    public function index(Request $request, SubsidiaryRepository $properties, UtilityExpenseRepository $expenses, UtilityExpenseService $service): Response
    {
        $propertyId = $request->query->getString('subsidiary', 'all');
        $property = 'all' === $propertyId ? null : $properties->find(ctype_digit($propertyId) ? (int) $propertyId : 0);
        if ('all' !== $propertyId && !$property instanceof Subsidiary) { throw $this->createNotFoundException(); }
        try {
            $start = $this->parseDate($request->query->getString('start', (new \DateTimeImmutable('first day of this month'))->format('Y-m-d')));
            $end = $this->parseDate($request->query->getString('end', (new \DateTimeImmutable('today'))->format('Y-m-d')));
            if ($end < $start) { throw new \InvalidArgumentException(); }
        } catch (\InvalidArgumentException) { throw $this->createNotFoundException(); }
        $search = mb_substr(trim($request->query->getString('search')), 0, 100);
        $rows = $expenses->findForPeriod($property, $start, $end, $search);
        return $this->render('Inventory/utilities.html.twig', ['properties' => $properties->findAll(), 'selectedProperty' => $property, 'start' => $start, 'end' => $end, 'search' => $search, 'expenses' => $rows, 'totals' => $service->totals($rows), 'today' => new \DateTimeImmutable('today')]);
    }

    #[Route('', name: 'operations.utilities.create', methods: ['POST'])]
    public function create(Request $request, SubsidiaryRepository $properties, UtilityExpenseService $service, TranslatorInterface $translator): Response
    {
        if (!$this->isCsrfTokenValid('utility_expense', $request->request->getString('_token'))) { throw $this->createAccessDeniedException(); }
        try {
            $property = $properties->find($request->request->getInt('subsidiary'));
            $amount = trim($request->request->getString('amount'));
            if (!$property instanceof Subsidiary || !preg_match('/^(\d{1,9})(?:\.(\d{1,2}))?$/', $amount, $parts)) { throw new \InvalidArgumentException(); }
            $date = $this->parseDate($request->request->getString('date'));
            $user = $this->getUser();
            $expense = new UtilityExpense($property, $date, $request->request->getString('category'), $request->request->getString('description'), ((int) $parts[1]) * 100 + (int) str_pad($parts[2] ?? '0', 2, '0'), $request->request->getString('currency'), $request->request->getString('payee'), $request->request->getString('reference'), $user instanceof User ? $user : null);
            $service->record($expense);
            $this->addFlash('success', $translator->trans('utility.saved', [], 'Inventory'));
        } catch (\InvalidArgumentException) { $this->addFlash('danger', $translator->trans('utility.error.invalid', [], 'Inventory')); }
        return $this->redirectToRoute('operations.utilities');
    }

    /** Reject invalid or normalised dates. */
    private function parseDate(string $value): \DateTimeImmutable
    {
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        if (!$date || $date->format('Y-m-d') !== $value) { throw new \InvalidArgumentException(); }
        return $date;
    }
}
