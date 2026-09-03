<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Entity;

enum ProductStatus: string
{
    case Active = 'active';
    case Inactive = 'inactive';
}
