<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * The concrete STI leaf. Its owning OneToOne to ReplicaBadge is NOT NULL,
 * exactly the shape that would be refused with a \LogicException outside an
 * inheritance hierarchy (BKL-373) — but Doctrine never marks a join column
 * unique under SINGLE_TABLE inheritance, so this association must instead be
 * left kept by reference on replicate, like a ManyToOne.
 */
#[ORM\Entity]
class ReplicaStiChild extends ReplicaStiParent
{
    #[ORM\OneToOne(targetEntity: ReplicaBadge::class)]
    #[ORM\JoinColumn(nullable: false)]
    private ReplicaBadge $badge;

    public function getBadge(): ReplicaBadge
    {
        return $this->badge;
    }

    public function setBadge(ReplicaBadge $badge): static
    {
        $this->badge = $badge;

        return $this;
    }
}
