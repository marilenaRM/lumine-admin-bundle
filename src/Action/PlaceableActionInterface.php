<?php

declare(strict_types=1);

namespace LumineAdmin\Action;

interface PlaceableActionInterface
{
    public function withPlacement(ActionPlacement $placement): static;
    public function getPlacement(): ActionPlacement;
}
