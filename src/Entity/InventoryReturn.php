<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\InventoryReturnRepository;
use Doctrine\ORM\Mapping as ORM;

/** An immutable return of reusable stock to its original purchase lot. */
#[ORM\Entity(repositoryClass: InventoryReturnRepository::class)]
#[ORM\Table(name: 'inventory_returns')]
class InventoryReturn
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    public function __construct(
        #[ORM\ManyToOne(targetEntity: InventoryIssue::class)]
        #[ORM\JoinColumn(nullable: false, onDelete: 'RESTRICT')]
        private InventoryIssue $issue,
        #[ORM\Column]
        private int $quantity,
        #[ORM\Column(type: 'date_immutable')]
        private \DateTimeImmutable $returnedAt,
        #[ORM\ManyToOne(targetEntity: User::class)]
        #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
        private ?User $recordedBy,
    ) {
        if ($quantity < 1 || !$issue->getLot()->getItem()->isReusable() || $returnedAt < $issue->getIssuedAt()) {
            throw new \InvalidArgumentException('inventory.error.return_invalid');
        }
    }

    public function getId(): ?int { return $this->id; }
    public function setId(int $id): void { $this->id = $id; }
    public function getIssue(): InventoryIssue { return $this->issue; }
    public function getQuantity(): int { return $this->quantity; }
    public function getReturnedAt(): \DateTimeImmutable { return $this->returnedAt; }
    public function getRecordedBy(): ?User { return $this->recordedBy; }
}
