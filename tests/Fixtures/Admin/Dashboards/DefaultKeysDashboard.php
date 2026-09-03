<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Admin\Dashboards;

use LumineAdmin\Attribute\AsDashboard;
use LumineAdmin\Dashboard\AbstractDashboard;

#[AsDashboard(slug: 'default-keys', label: 'Default Keys Fixture')]
final class DefaultKeysDashboard extends AbstractDashboard
{
    public function configureWidgets(): array
    {
        return [];
    }
}
