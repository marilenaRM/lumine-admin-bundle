<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Admin\Dashboards;

use LumineAdmin\Attribute\AsDashboard;
use LumineAdmin\Dashboard\AbstractDashboard;

#[AsDashboard(slug: 'literal-title', label: 'Literal Title Fixture')]
final class LiteralTitleDashboard extends AbstractDashboard
{
    public function getTitle(): string
    {
        return 'Untranslated Fixture Title';
    }

    public function getSubtitle(): string
    {
        return 'Untranslated fixture subtitle';
    }

    public function configureWidgets(): array
    {
        return [];
    }
}
