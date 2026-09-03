<?php

declare(strict_types=1);

namespace LumineAdmin\Action;

use LumineAdmin\DataProvider\DataProviderInterface;

interface BadgeCapableInterface
{
    public function withBadge(int|callable $value): static;

    public function withBadgeColor(string $color): static;

    public function resolveBadge(DataProviderInterface $dataProvider): int;

    public function resolveBadgeColor(): string;

    public function hasBadge(): bool;
}
