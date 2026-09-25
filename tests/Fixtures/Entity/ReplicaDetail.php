<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'admin_test_replica_detail')]
class ReplicaDetail
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private string $note = '';

    #[ORM\OneToOne(targetEntity: ReplicaRecord::class, inversedBy: 'detail')]
    #[ORM\JoinColumn(nullable: false)]
    private ReplicaRecord $record;

    #[ORM\OneToOne(targetEntity: ReplicaBadge::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?ReplicaBadge $badge = null;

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

    public function getBadge(): ?ReplicaBadge
    {
        return $this->badge;
    }

    public function setBadge(?ReplicaBadge $badge): static
    {
        $this->badge = $badge;

        return $this;
    }
}
