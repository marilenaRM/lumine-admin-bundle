<?php

declare(strict_types=1);

namespace LumineAdmin\Action;

interface ExternalUrlActionInterface
{
    public function getUrl(): string;

    public function getTarget(): string;
}
