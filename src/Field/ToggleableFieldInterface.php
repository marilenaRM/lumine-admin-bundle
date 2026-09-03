<?php

declare(strict_types=1);

namespace LumineAdmin\Field;

interface ToggleableFieldInterface
{
    public function isToggleable(): bool;
}
