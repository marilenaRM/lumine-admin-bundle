<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Entity;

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
}
