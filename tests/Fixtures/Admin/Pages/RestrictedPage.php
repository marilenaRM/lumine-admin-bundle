<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Admin\Pages;

use LumineAdmin\Attribute\AsAdminPage;
use LumineAdmin\Page\AbstractAdminPage;

#[AsAdminPage('/restricted-page', 'Restricted page', role: 'ROLE_SUPER_ADMIN')]
final class RestrictedPage extends AbstractAdminPage
{
    public function getTemplate(): string
    {
        return 'admin/features.html.twig';
    }
}
