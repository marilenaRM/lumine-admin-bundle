<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * An owning OneToOne with a composite (two-column) join, NOT NULL, unlisted.
 * Doctrine gives a composite OneToOne join no per-column `unique` flag; it
 * adds a table-level `target_uniq` constraint instead
 * (ToOneOwningSideMapping::__construct(), ORM 3, and
 * ClassMetadataInfo::_validateAndCompleteOneToOneMapping(), ORM 2.17, both at
 * the `$uniqueConstraintColumns` branch). isUniqueOwningOneToOne() must read
 * that constraint to apply the null/refuse rule here too, instead of letting
 * the DB's own composite unique constraint surface as a 500 on `flush()`.
 */
#[ORM\Entity]
#[ORM\Table(name: 'admin_test_replica_composite_owner')]
class ReplicaCompositeOwner
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private string $name = '';

    #[ORM\OneToOne(targetEntity: ReplicaCompositeKey::class)]
    #[ORM\JoinColumn(name: 'target_part_a', referencedColumnName: 'part_a', nullable: false)]
    #[ORM\JoinColumn(name: 'target_part_b', referencedColumnName: 'part_b', nullable: false)]
    private ReplicaCompositeKey $target;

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

    public function getTarget(): ReplicaCompositeKey
    {
        return $this->target;
    }

    public function setTarget(ReplicaCompositeKey $target): static
    {
        $this->target = $target;

        return $this;
    }
}
