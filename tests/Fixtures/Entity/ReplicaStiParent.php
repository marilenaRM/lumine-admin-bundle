<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * A minimal single-table-inheritance ("STI") hierarchy used to prove that a
 * replicated owning OneToOne whose join column carries no unique index
 * (BKL-373: Doctrine never adds one under STI) is left kept by reference,
 * like a ManyToOne, instead of being nulled, copied or refused.
 */
#[ORM\Entity]
#[ORM\Table(name: 'admin_test_replica_sti')]
#[ORM\InheritanceType('SINGLE_TABLE')]
#[ORM\DiscriminatorColumn(name: 'discr', type: 'string')]
#[ORM\DiscriminatorMap(['child' => ReplicaStiChild::class])]
class ReplicaStiParent
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    #[ORM\Column(length: 100)]
    protected string $name = '';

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
}
