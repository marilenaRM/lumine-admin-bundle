<?php

declare(strict_types=1);

namespace LumineAdmin\Action;

trait ShortcutCapableTrait
{
    private ?string $shortcut = null;

    public function withShortcut(string $shortcut): static
    {
        $this->shortcut = $shortcut;

        return $this;
    }

    public function getShortcut(): ?string
    {
        return $this->shortcut;
    }
}
