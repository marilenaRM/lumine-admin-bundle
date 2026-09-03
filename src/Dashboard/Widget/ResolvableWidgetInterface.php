<?php

declare(strict_types=1);

namespace LumineAdmin\Dashboard\Widget;

use Doctrine\ORM\EntityManagerInterface;
use LumineAdmin\Dashboard\Filter\DashboardFilters;

interface ResolvableWidgetInterface extends WidgetInterface
{
    public function resolve(EntityManagerInterface $em, ?DashboardFilters $filters): void;
}
