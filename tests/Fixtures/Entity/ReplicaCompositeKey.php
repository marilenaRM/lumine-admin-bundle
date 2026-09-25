<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * The target of a composite-join owning OneToOne (BKL-373 review fix): a
 * two-column primary key, not single-table inheritance, used to prove that
 * isUniqueOwningOneToOne() also recognizes a composite join as unique —
 * Doctrine marks it unique through a table-level `<field>_uniq` constraint
 * instead of a per-column `unique` flag.
 */
#[ORM\Entity]
#[ORM\Table(name: 'admin_test_replica_composite_key')]
class ReplicaCompositeKey
{
    #[ORM\Id]
    #[ORM\Column(length: 50)]
    private string $partA;

    #[ORM\Id]
    #[ORM\Column(length: 50)]
    private string $partB;

    #[ORM\Column(length: 100)]
    private string $label = '';

    public function __construct(string $partA, string $partB)
    {
        $this->partA = $partA;
        $this->partB = $partB;
    }

    public function getPartA(): string
    {
        return $this->partA;
    }

    public function getPartB(): string
    {
        return $this->partB;
    }

    public function getLabel(): string
    {
        return $this->label;
    }

    public function setLabel(string $label): static
    {
        $this->label = $label;

        return $this;
    }
}
