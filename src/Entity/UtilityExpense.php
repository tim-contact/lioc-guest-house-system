<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\UtilityExpenseRepository;
use Doctrine\ORM\Mapping as ORM;

/** An independent utility or property service expenditure. */
#[ORM\Entity(repositoryClass: UtilityExpenseRepository::class)]
#[ORM\Table(name: 'utility_expenses')]
#[ORM\Index(name: 'IDX_UTILITY_PROPERTY_DATE', columns: ['subsidiary_id', 'expense_date'])]
class UtilityExpense
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    public function __construct(
        #[ORM\ManyToOne(targetEntity: Subsidiary::class)]
        #[ORM\JoinColumn(nullable: false, onDelete: 'RESTRICT')]
        private Subsidiary $subsidiary,
        #[ORM\Column(type: 'date_immutable')]
        private \DateTimeImmutable $expenseDate,
        #[ORM\Column(length: 80)]
        private string $category,
        #[ORM\Column(length: 255)]
        private string $description,
        #[ORM\Column(type: 'bigint')]
        private int $amountMinor,
        #[ORM\Column(length: 3)]
        private string $currency,
        #[ORM\Column(length: 120, nullable: true)]
        private ?string $payee,
        #[ORM\Column(length: 120, nullable: true)]
        private ?string $reference,
        #[ORM\ManyToOne(targetEntity: User::class)]
        #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
        private ?User $recordedBy,
    ) {
        $this->category = trim($category);
        $this->description = trim($description);
        $this->currency = strtoupper(trim($currency));
        $this->payee = trim($payee ?? '') ?: null;
        $this->reference = trim($reference ?? '') ?: null;
        if ('' === $this->category || mb_strlen($this->category) > 80 || '' === $this->description || mb_strlen($this->description) > 255 || $amountMinor < 0 || $amountMinor > 100000000000 || !preg_match('/^[A-Z]{3}$/', $this->currency) || mb_strlen($this->payee ?? '') > 120 || mb_strlen($this->reference ?? '') > 120) {
            throw new \InvalidArgumentException('utility.error.invalid');
        }
    }

    public function getId(): ?int { return $this->id; }
    public function setId(int $id): void { $this->id = $id; }
    public function getSubsidiary(): Subsidiary { return $this->subsidiary; }
    public function getExpenseDate(): \DateTimeImmutable { return $this->expenseDate; }
    public function getCategory(): string { return $this->category; }
    public function getDescription(): string { return $this->description; }
    public function getAmountMinor(): int { return $this->amountMinor; }
    public function getCurrency(): string { return $this->currency; }
    public function getPayee(): ?string { return $this->payee; }
    public function getReference(): ?string { return $this->reference; }
    public function getRecordedBy(): ?User { return $this->recordedBy; }
}
