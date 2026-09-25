<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'admin_test_replica_record')]
class ReplicaRecord
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private string $name = '';

    #[ORM\OneToOne(targetEntity: ReplicaDetail::class, mappedBy: 'record')]
    private ?ReplicaDetail $detail = null;

    #[ORM\OneToOne(targetEntity: ReplicaBadge::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?ReplicaBadge $badge = null;

    /** @var Collection<int, ReplicaChild> */
    #[ORM\OneToMany(targetEntity: ReplicaChild::class, mappedBy: 'record')]
    private Collection $children;

    public function __construct()
    {
        $this->children = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getDetail(): ?ReplicaDetail
    {
        return $this->detail;
    }

    public function setDetail(?ReplicaDetail $detail): static
    {
        $this->detail = $detail;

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

    /** @return Collection<int, ReplicaChild> */
    public function getChildren(): Collection
    {
        return $this->children;
    }

    public function addChild(ReplicaChild $child): static
    {
        if (!$this->children->contains($child)) {
            $this->children->add($child);
            $child->setRecord($this);
        }

        return $this;
    }
}
