<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * A DEC-039 OneToMany child of ReplicaRecord carrying its own owning
 * OneToOne ('requiredBadge'), NOT NULL and distinct from its back-reference
 * ('record'), used to prove BKL-373/AC4's refusal on a copied child.
 */
#[ORM\Entity]
#[ORM\Table(name: 'admin_test_replica_child')]
class ReplicaChild
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private string $note = '';

    #[ORM\ManyToOne(targetEntity: ReplicaRecord::class, inversedBy: 'children')]
    #[ORM\JoinColumn(nullable: false)]
    private ReplicaRecord $record;

    #[ORM\OneToOne(targetEntity: ReplicaBadge::class)]
    #[ORM\JoinColumn(nullable: false)]
    private ReplicaBadge $requiredBadge;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNote(): string
    {
        return $this->note;
    }

    public function setNote(string $note): static
    {
        $this->note = $note;

        return $this;
    }

    public function getRecord(): ReplicaRecord
    {
        return $this->record;
    }

    public function setRecord(ReplicaRecord $record): static
    {
        $this->record = $record;

        return $this;
    }

    public function getRequiredBadge(): ReplicaBadge
    {
        return $this->requiredBadge;
    }

    public function setRequiredBadge(ReplicaBadge $requiredBadge): static
    {
        $this->requiredBadge = $requiredBadge;

        return $this;
    }
}
