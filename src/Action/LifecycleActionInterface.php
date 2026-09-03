<?php

declare(strict_types=1);

namespace LumineAdmin\Action;

interface LifecycleActionInterface
{
    public function validateUsing(callable $validator): static;

    public function before(callable $hook): static;

    public function after(callable $hook): static;
}
