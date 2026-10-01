<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Unit\Resource;

use Doctrine\ORM\EntityManagerInterface;
use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Attribute\AsAdminResource;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Resource\AbstractResource;
use LumineAdmin\SoftDelete\SoftDeletableInterface;
use PHPUnit\Framework\TestCase;

final class AbstractResourceTest extends TestCase
{
    private function resourceWithAttribute(AsAdminResource $attr): AbstractResource
    {
        return new class($attr) extends AbstractResource {
            public function __construct(private readonly AsAdminResource $overrideAttr) {}
            public function getEntityClass(): string { return \stdClass::class; }
            public function configureFields(): FieldCollection { return FieldCollection::make(); }
            public function configureActions(): ActionCollection { return ActionCollection::make(); }
            private function readAttribute(): ?AsAdminResource { return $this->overrideAttr; }
        };
    }

    private function bareResource(): AbstractResource
    {
        return new class extends AbstractResource {
            public function getEntityClass(): string { return \stdClass::class; }
            public function configureFields(): FieldCollection { return FieldCollection::make(); }
            public function configureActions(): ActionCollection { return ActionCollection::make(); }
        };
    }

    public function testGetLabelFallbackFromClassName(): void
    {
        $resource = $this->bareResource();
        self::assertStringEndsWith('s', $resource->getLabel());
    }

    public function testGetSlugFallbackFromEntityClass(): void
    {
        $resource = $this->bareResource();
        self::assertSame('stdclass', $resource->getSlug());
    }

    public function testGetIconDefaultWithoutAttribute(): void
    {
        $resource = $this->bareResource();
        self::assertSame('squares-2x2', $resource->getIcon());
    }

    public function testGetOrderDefaultWithoutAttribute(): void
    {
        $resource = $this->bareResource();
        self::assertSame(0, $resource->getOrder());
    }

    public function testGetPerPageDefaultWithoutAttribute(): void
    {
        $resource = $this->bareResource();
        self::assertSame(15, $resource->getPerPage());
    }

    public function testGetPerPageFromAttribute(): void
    {
        $resource = new AttributePaginatedResource();
        self::assertSame(25, $resource->getPerPage());
    }

    public function testGetPerPageCanBeOverridden(): void
    {
        $resource = new class extends AbstractResource {
            public function getEntityClass(): string { return \stdClass::class; }
            public function configureFields(): FieldCollection { return FieldCollection::make(); }
            public function configureActions(): ActionCollection { return ActionCollection::make(); }
            public function getPerPage(): int { return 50; }
        };

        self::assertSame(50, $resource->getPerPage());
    }

    public function testGetPerPageRejectsInvalidAttributeValue(): void
    {
        $resource = new InvalidAttributePaginatedResource();

        $this->expectException(\LogicException::class);
        $this->expectExceptionMessage('must configure a positive per-page value');

        $resource->getPerPage();
    }

    public function testGetEntityLabelUsesStringRepresentation(): void
    {
        $resource = $this->bareResource();
        $entity = new class {
            public function __toString(): string
            {
                return 'Displayed record';
            }
        };

        self::assertSame('Displayed record', $resource->getEntityLabel($entity));
    }

    public function testGetEntityLabelUsesCommonBusinessGetter(): void
    {
        $resource = $this->bareResource();
        $entity = new class {
            public function getName(): string
            {
                return 'Media cover';
            }
        };

        self::assertSame('Media cover', $resource->getEntityLabel($entity));
    }

    public function testGetEntityLabelIgnoresBlankCommonBusinessGetter(): void
    {
        $resource = $this->bareResource();
        $entity = new class {
            public function getId(): int
            {
                return 42;
            }

            public function getName(): string
            {
                return ' ';
            }
        };

        self::assertSame('#42', $resource->getEntityLabel($entity));
    }

    public function testGetEntityLabelFallsBackToIdentifier(): void
    {
        $resource = $this->bareResource();
        $entity = new class {
            public function getId(): int
            {
                return 42;
            }
        };

        self::assertSame('#42', $resource->getEntityLabel($entity));
    }

    public function testGetEntityIdentifierCastsStringableIdentifierToString(): void
    {
        $resource = $this->bareResource();
        $entity = new class {
            public function getId(): object
            {
                return new class {
                    public function __toString(): string
                    {
                        return '0190f3a1-7c2e-7d4b-9a1e-3b5c6d7e8f90';
                    }
                };
            }
        };

        self::assertSame('0190f3a1-7c2e-7d4b-9a1e-3b5c6d7e8f90', $resource->getEntityIdentifier($entity));
    }

    public function testGetEntityIdentifierKeepsIntIdentifier(): void
    {
        $resource = $this->bareResource();
        $entity = new class {
            public function getId(): int
            {
                return 42;
            }
        };

        self::assertSame(42, $resource->getEntityIdentifier($entity));
    }

    public function testGetEntityIdentifierKeepsStringIdentifier(): void
    {
        $resource = $this->bareResource();
        $entity = new class {
            public function getId(): string
            {
                return 'code-064';
            }
        };

        self::assertSame('code-064', $resource->getEntityIdentifier($entity));
    }

    public function testGetEntityIdentifierThrowsWithoutIdentifier(): void
    {
        $resource = $this->bareResource();
        $entity = new class {
            public function getId(): ?int
            {
                return null;
            }
        };

        $this->expectException(\LogicException::class);
        $this->expectExceptionMessage('has no identifier.');

        $resource->getEntityIdentifier($entity);
    }

    public function testGetEntityLabelFallsBackToStringableIdentifier(): void
    {
        $resource = $this->bareResource();
        $entity = new class {
            public function getId(): object
            {
                return new class {
                    public function __toString(): string
                    {
                        return '0190f3a1-7c2e-7d4b-9a1e-3b5c6d7e8f90';
                    }
                };
            }
        };

        self::assertSame('#0190f3a1-7c2e-7d4b-9a1e-3b5c6d7e8f90', $resource->getEntityLabel($entity));
    }

    public function testResolveBadgeReturnsZeroWithoutCallback(): void
    {
        $resource = $this->bareResource();

        self::assertSame(0, $resource->resolveBadge());
    }

    public function testResolveBadgeCallsCallbackAndReturnsCount(): void
    {
        $resource = new class extends AbstractResource {
            public function __construct() { parent::__construct(); $this->setBadge(fn () => 7); }
            public function getEntityClass(): string { return \stdClass::class; }
            public function configureFields(): FieldCollection { return FieldCollection::make(); }
            public function configureActions(): ActionCollection { return ActionCollection::make(); }
        };

        self::assertSame(7, $resource->resolveBadge());
    }

    public function testSetBadgeReturnsSelf(): void
    {
        $captured = null;
        $resource = new class($captured) extends AbstractResource {
            public function __construct(mixed &$ref) { parent::__construct(); $ref = $this->setBadge(fn () => 0); }
            public function getEntityClass(): string { return \stdClass::class; }
            public function configureFields(): FieldCollection { return FieldCollection::make(); }
            public function configureActions(): ActionCollection { return ActionCollection::make(); }
        };

        self::assertSame($resource, $captured);
    }

    public function testResolveBadgeReturnsFallbackZeroOnException(): void
    {
        $resource = new class extends AbstractResource {
            public function __construct() { parent::__construct(); $this->setBadge(fn () => throw new \RuntimeException('db down')); }
            public function getEntityClass(): string { return \stdClass::class; }
            public function configureFields(): FieldCollection { return FieldCollection::make(); }
            public function configureActions(): ActionCollection { return ActionCollection::make(); }
        };

        self::assertSame(0, $resource->resolveBadge());
    }

    public function testIsSoftDeletableReturnsFalseWhenDeletedAtIsString(): void
    {
        $entityClass = new class { public string $deletedAt = ''; };
        $fqcn = get_class($entityClass);
        $resource = new class($fqcn) extends AbstractResource {
            public function __construct(private readonly string $entityFqcn) { parent::__construct(); }
            public function getEntityClass(): string { return $this->entityFqcn; }
            public function configureFields(): FieldCollection { return FieldCollection::make(); }
            public function configureActions(): ActionCollection { return ActionCollection::make(); }
        };
        self::assertFalse($resource->isSoftDeletable());
    }

    public function testIsSoftDeletableReturnsFalseWhenDeletedAtIsInt(): void
    {
        $entityClass = new class { public int $deletedAt = 0; };
        $fqcn = get_class($entityClass);
        $resource = new class($fqcn) extends AbstractResource {
            public function __construct(private readonly string $entityFqcn) { parent::__construct(); }
            public function getEntityClass(): string { return $this->entityFqcn; }
            public function configureFields(): FieldCollection { return FieldCollection::make(); }
            public function configureActions(): ActionCollection { return ActionCollection::make(); }
        };
        self::assertFalse($resource->isSoftDeletable());
    }

    public function testIsSoftDeletableReturnsFalseWhenDeletedAtIsBool(): void
    {
        $entityClass = new class { public bool $deletedAt = false; };
        $fqcn = get_class($entityClass);
        $resource = new class($fqcn) extends AbstractResource {
            public function __construct(private readonly string $entityFqcn) { parent::__construct(); }
            public function getEntityClass(): string { return $this->entityFqcn; }
            public function configureFields(): FieldCollection { return FieldCollection::make(); }
            public function configureActions(): ActionCollection { return ActionCollection::make(); }
        };
        self::assertFalse($resource->isSoftDeletable());
    }

    public function testIsSoftDeletableReturnsTrueWhenDeletedAtIsNullableDateTimeImmutable(): void
    {
        $entityClass = new class { public ?\DateTimeImmutable $deletedAt = null; };
        $fqcn = get_class($entityClass);
        $resource = new class($fqcn) extends AbstractResource {
            public function __construct(private readonly string $entityFqcn) { parent::__construct(); }
            public function getEntityClass(): string { return $this->entityFqcn; }
            public function configureFields(): FieldCollection { return FieldCollection::make(); }
            public function configureActions(): ActionCollection { return ActionCollection::make(); }
        };
        self::assertTrue($resource->isSoftDeletable());
    }

    public function testIsSoftDeletableReturnsTrueWhenDeletedAtIsNullableDateTimeInterface(): void
    {
        $entityClass = new class { public ?\DateTimeInterface $deletedAt = null; };
        $fqcn = get_class($entityClass);
        $resource = new class($fqcn) extends AbstractResource {
            public function __construct(private readonly string $entityFqcn) { parent::__construct(); }
            public function getEntityClass(): string { return $this->entityFqcn; }
            public function configureFields(): FieldCollection { return FieldCollection::make(); }
            public function configureActions(): ActionCollection { return ActionCollection::make(); }
        };
        self::assertTrue($resource->isSoftDeletable());
    }

    public function testIsSoftDeletableReturnsFalseWhenDeletedAtIsNonNullableDateTimeImmutable(): void
    {
        $entityClass = new class { public \DateTimeImmutable $deletedAt; public function __construct() { $this->deletedAt = new \DateTimeImmutable(); } };
        $fqcn = get_class($entityClass);
        $resource = new class($fqcn) extends AbstractResource {
            public function __construct(private readonly string $entityFqcn) { parent::__construct(); }
            public function getEntityClass(): string { return $this->entityFqcn; }
            public function configureFields(): FieldCollection { return FieldCollection::make(); }
            public function configureActions(): ActionCollection { return ActionCollection::make(); }
        };
        self::assertFalse($resource->isSoftDeletable());
    }

    public function testIsSoftDeletableReturnsTrueWhenEntityImplementsSoftDeletableInterface(): void
    {
        $entityClass = new class implements SoftDeletableInterface {
            private ?\DateTimeImmutable $deletedAt = null;
            public function getDeletedAt(): ?\DateTimeImmutable { return $this->deletedAt; }
            public function setDeletedAt(?\DateTimeImmutable $deletedAt): static { $this->deletedAt = $deletedAt; return $this; }
        };
        $fqcn = get_class($entityClass);
        $resource = new class($fqcn) extends AbstractResource {
            public function __construct(private readonly string $entityFqcn) { parent::__construct(); }
            public function getEntityClass(): string { return $this->entityFqcn; }
            public function configureFields(): FieldCollection { return FieldCollection::make(); }
            public function configureActions(): ActionCollection { return ActionCollection::make(); }
        };
        self::assertTrue($resource->isSoftDeletable());
    }

    public function testIsEntityDeletedReturnsTrueWhenDeletedAtIsSet(): void
    {
        $resource = new class extends AbstractResource {
            public function getEntityClass(): string { return BklSiblingOne::class; }
            public function configureFields(): FieldCollection { return FieldCollection::make(); }
            public function configureActions(): ActionCollection { return ActionCollection::make(); }
        };

        $entity = new BklSiblingOne();
        $entity->deletedAt = new \DateTimeImmutable();

        self::assertTrue($resource->isEntityDeleted($entity));
    }

    public function testIsEntityDeletedReturnsFalseWhenDeletedAtIsNull(): void
    {
        $resource = new class extends AbstractResource {
            public function getEntityClass(): string { return BklSiblingOne::class; }
            public function configureFields(): FieldCollection { return FieldCollection::make(); }
            public function configureActions(): ActionCollection { return ActionCollection::make(); }
        };

        self::assertFalse($resource->isEntityDeleted(new BklSiblingOne()));
    }

    public function testIsEntityDeletedReturnsFalseInsteadOfThrowingForASiblingSubclass(): void
    {
        // BKL-370: an STI-style hierarchy where BklSiblingOne and BklSiblingTwo both
        // extend BklSiblingParent, but only BklSiblingOne declares 'deletedAt'. A
        // resource whose getEntityClass() is BklSiblingOne must not throw when
        // asked about a BklSiblingTwo instance (a sibling, not an instance of
        // BklSiblingOne) — e.g. a custom caller of isEntityDeleted() resolved the
        // resource for a different concrete class than the entity being checked.
        $resource = new class extends AbstractResource {
            public function getEntityClass(): string { return BklSiblingOne::class; }
            public function configureFields(): FieldCollection { return FieldCollection::make(); }
            public function configureActions(): ActionCollection { return ActionCollection::make(); }
        };

        self::assertFalse($resource->isEntityDeleted(new BklSiblingTwo()));
    }

    public function testSoftDeleteWritesDeletedAtOnADoctrineProxySubclassInstance(): void
    {
        // BKL-392: a Doctrine proxy is a subclass of the entity and cannot see the
        // parent's private 'deletedAt'; the write must reflect the declared class.
        $resource = $this->bklSoftDeletableResource();
        $entity = new BklSoftDeletableProxy();

        $resource->softDelete($entity);

        self::assertInstanceOf(\DateTimeImmutable::class, $entity->getDeletedAt());
    }

    public function testRestoreResetsDeletedAtOnADoctrineProxySubclassInstance(): void
    {
        $resource = $this->bklSoftDeletableResource();
        $entity = new BklSoftDeletableProxy();
        $resource->softDelete($entity);

        $resource->restore($entity);

        self::assertNull($entity->getDeletedAt());
    }

    public function testIsEntityDeletedFollowsSoftDeleteAndRestoreOnADoctrineProxySubclassInstance(): void
    {
        $resource = $this->bklSoftDeletableResource();
        $entity = new BklSoftDeletableProxy();

        $resource->softDelete($entity);
        self::assertTrue($resource->isEntityDeleted($entity));

        $resource->restore($entity);
        self::assertFalse($resource->isEntityDeleted($entity));
    }

    public function testSoftDeleteAndRestoreStillWorkOnAPlainEntityWithoutTheInterface(): void
    {
        $resource = $this->bklSoftDeletableResource();
        $entity = new BklSoftDeletable();

        $resource->softDelete($entity);
        self::assertInstanceOf(\DateTimeImmutable::class, $entity->getDeletedAt());
        self::assertTrue($resource->isEntityDeleted($entity));

        $resource->restore($entity);
        self::assertNull($entity->getDeletedAt());
        self::assertFalse($resource->isEntityDeleted($entity));
    }

    public function testSoftDeleteAndRestoreStillUseTheInterfaceWhenImplemented(): void
    {
        $resource = $this->bklSoftDeletableResource();
        $entity = new BklInterfaceSoftDeletable();

        $resource->softDelete($entity);
        self::assertInstanceOf(\DateTimeImmutable::class, $entity->getDeletedAt());
        self::assertTrue($resource->isEntityDeleted($entity));

        $resource->restore($entity);
        self::assertNull($entity->getDeletedAt());
    }

    public function testSoftDeleteAndRestoreStillThrowWhenTheEntityClassHasNoDeletedAtProperty(): void
    {
        $resource = new class extends AbstractResource {
            public function getEntityClass(): string { return BklSiblingTwo::class; }
            public function configureFields(): FieldCollection { return FieldCollection::make(); }
            public function configureActions(): ActionCollection { return ActionCollection::make(); }
        };

        try {
            $resource->softDelete(new BklSiblingTwo());
            self::fail('softDelete() must throw ReflectionException.');
        } catch (\ReflectionException) {
        }

        $this->expectException(\ReflectionException::class);
        $resource->restore(new BklSiblingTwo());
    }

    private function bklSoftDeletableResource(): AbstractResource
    {
        return new class extends AbstractResource {
            public function getEntityClass(): string { return BklSoftDeletable::class; }
            public function configureFields(): FieldCollection { return FieldCollection::make(); }
            public function configureActions(): ActionCollection { return ActionCollection::make(); }
        };
    }

    public function testConfigureFormOptionsReturnsEmptyArrayByDefault(): void
    {
        $resource = $this->bareResource();

        self::assertSame([], $resource->configureFormOptions('create'));
        self::assertSame([], $resource->configureFormOptions('edit'));
        self::assertSame([], $resource->configureFormOptions('modal_create'));
        self::assertSame([], $resource->configureFormOptions('modal_edit'));
    }

    public function testConfigureFormOptionsCanBeOverriddenPerOperation(): void
    {
        $resource = new class extends AbstractResource {
            public function getEntityClass(): string { return \stdClass::class; }
            public function configureFields(): FieldCollection { return FieldCollection::make(); }
            public function configureActions(): ActionCollection { return ActionCollection::make(); }

            public function configureFormOptions(string $operation): array
            {
                return match ($operation) {
                    'create' => ['validation_groups' => ['Default', 'create']],
                    'edit'   => ['validation_groups' => ['Default', 'edit']],
                    default  => [],
                };
            }
        };

        self::assertSame(['validation_groups' => ['Default', 'create']], $resource->configureFormOptions('create'));
        self::assertSame(['validation_groups' => ['Default', 'edit']], $resource->configureFormOptions('edit'));
        self::assertSame([], $resource->configureFormOptions('modal_create'));
    }

    public function testConfigureFormOptionsCanReturnArbitraryFormOptions(): void
    {
        $resource = new class extends AbstractResource {
            public function getEntityClass(): string { return \stdClass::class; }
            public function configureFields(): FieldCollection { return FieldCollection::make(); }
            public function configureActions(): ActionCollection { return ActionCollection::make(); }

            public function configureFormOptions(string $operation): array
            {
                return ['attr' => ['data-controller' => 'my-form']];
            }
        };

        self::assertSame(['attr' => ['data-controller' => 'my-form']], $resource->configureFormOptions('create'));
    }

    public function testBuildFilteredQueryBuilderThrowsLogicExceptionWhenNoRootAlias(): void
    {
        $qb = $this->createMock(\Doctrine\ORM\QueryBuilder::class);
        $qb->method('getRootAliases')->willReturn([]);

        $classMetadata = $this->createMock(\Doctrine\ORM\Mapping\ClassMetadata::class);
        $classMetadata->method('getSingleIdentifierFieldName')->willReturn('id');

        $em = $this->createMock(EntityManagerInterface::class);
        $em->method('getClassMetadata')->willReturn($classMetadata);

        $resource = new class($qb) extends AbstractResource {
            public function __construct(private readonly \Doctrine\ORM\QueryBuilder $mockQb)
            {
                parent::__construct();
            }

            public function getEntityClass(): string { return \stdClass::class; }
            public function configureFields(): FieldCollection { return FieldCollection::make(); }
            public function configureActions(): ActionCollection { return ActionCollection::make(); }

            public function findDataCollection(): \Doctrine\ORM\QueryBuilder
            {
                return $this->mockQb;
            }
        };

        $this->expectException(\LogicException::class);
        $this->expectExceptionMessage('without any usable root alias');
        $resource->buildFilteredQueryBuilder($em, FieldCollection::make(), []);
    }
}

#[AsAdminResource(perPage: 25)]
final class AttributePaginatedResource extends AbstractResource
{
    public function getEntityClass(): string { return \stdClass::class; }
    public function configureFields(): FieldCollection { return FieldCollection::make(); }
    public function configureActions(): ActionCollection { return ActionCollection::make(); }
}

#[AsAdminResource(perPage: 0)]
final class InvalidAttributePaginatedResource extends AbstractResource
{
    public function getEntityClass(): string { return \stdClass::class; }
    public function configureFields(): FieldCollection { return FieldCollection::make(); }
    public function configureActions(): ActionCollection { return ActionCollection::make(); }
}

// BKL-370: sibling classes for testIsEntityDeletedReturnsFalseInsteadOfThrowingForASiblingSubclass().
class BklSiblingParent
{
}

class BklSiblingOne extends BklSiblingParent
{
    public ?\DateTimeImmutable $deletedAt = null;
}

class BklSiblingTwo extends BklSiblingParent
{
}

// BKL-392: private 'deletedAt' without SoftDeletableInterface, and a subclass standing in for a Doctrine proxy.
class BklSoftDeletable
{
    private ?\DateTimeImmutable $deletedAt = null;

    public function getDeletedAt(): ?\DateTimeImmutable
    {
        return $this->deletedAt;
    }
}

class BklSoftDeletableProxy extends BklSoftDeletable
{
}

class BklInterfaceSoftDeletable implements SoftDeletableInterface
{
    private ?\DateTimeImmutable $deletedAt = null;

    public function getDeletedAt(): ?\DateTimeImmutable
    {
        return $this->deletedAt;
    }

    public function setDeletedAt(?\DateTimeImmutable $deletedAt): static
    {
        $this->deletedAt = $deletedAt;

        return $this;
    }
}
