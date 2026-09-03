<?php

declare(strict_types=1);

namespace LumineAdmin\Action;

interface TooltipActionInterface
{
    public function withTooltip(string $tooltip): static;
    public function getTooltip(): ?string;
}
