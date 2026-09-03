<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Unit\Infolist;

use PHPUnit\Framework\TestCase;
use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Resource\AbstractResource;

final class ResourceInfolistTest extends TestCase
{
    public function testResourcesUseLegacyDetailFieldsByDefault(): void
    {
        $resource = new class extends AbstractResource {
            public function getEntityClass(): string
            {
                return \stdClass::class;
            }

            public function configureFields(): FieldCollection
            {
                return FieldCollection::make();
            }

            public function configureActions(): ActionCollection
            {
                return ActionCollection::make();
            }
        };

        self::assertNull($resource->configureInfolist());
    }
}
