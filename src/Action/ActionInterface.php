<?php

declare(strict_types=1);

namespace LumineAdmin\Action;

interface ActionInterface
{
    public function getName(): string;
    public function getLabel(): string;
    public function getIcon(): string;

    /**
     * @return string|\Symfony\Component\ExpressionLanguage\Expression|null
     */
    public function getRequiredRole(): string|object|null;
}
