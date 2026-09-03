<?php

declare(strict_types=1);

namespace LumineAdmin\Action;

/**
 * Valid colors: 'default', 'primary', 'danger', 'success', 'warning'.
 */
interface ColorableActionInterface
{
    public function withColor(string $color): static;
    public function getColor(): string;
}
