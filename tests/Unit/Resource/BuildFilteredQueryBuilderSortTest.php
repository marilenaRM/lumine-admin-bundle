<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Unit\Resource;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Mapping\ClassMetadata;
use Doctrine\ORM\QueryBuilder;
use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\TextField;
use LumineAdmin\Resource\AbstractResource;
use PHPUnit\Framework\TestCase;
use Symfony\Bundle\SecurityBundle\Security;

/**
 * BKL-362: a `sort`, dotted relation path included, is honored only for a
 * field declared in configureFields() that is sortable, not hidden and
 * granted by setPermission(). Everything else falls back to the default
 * id-DESC order and no join is added for the sort.
 */
final class BuildFilteredQueryBuilderSortTest extends TestCase
{
    private function em(bool $hasCustomerAssociation = true): EntityManagerInterface
    {
        $classMetadata = $this->createMock(ClassMetadata::class);
        $classMetadata->method('getSingleIdentifierFieldName')->willReturn('id');
        $classMetadata->method('hasAssociation')->willReturnCallback(
            static fn (string $field): bool => $hasCustomerAssociation && 'customer' === $field,
        );

        $em = $this->createMock(EntityManagerInterface::class);
        $em->method('getClassMetadata')->willReturn($classMetadata);

        return $em;
    }

    private function resourceFor(QueryBuilder $qb): AbstractResource
    {
        return new class($qb) extends AbstractResource {
            public function __construct(private readonly QueryBuilder $qb)
            {
                parent::__construct();
            }

            public function getEntityClass(): string { return \stdClass::class; }
            public function configureFields(): FieldCollection { return FieldCollection::make(); }
            public function configureActions(): ActionCollection { return ActionCollection::make(); }

            public function findDataCollection(): QueryBuilder
            {
                return $this->qb;
            }
        };
    }

    private function deniedSecurity(): Security
    {
        $security = $this->createMock(Security::class);
        $security->method('isGranted')->willReturnCallback(
            static fn (string $attribute): bool => 'ROLE_HR' !== $attribute,
        );

        return $security;
    }

    /** @return list<string> */
    private function orderByParts(QueryBuilder $qb): array
    {
        return array_map('strval', $qb->getDQLPart('orderBy'));
    }

    public function testUndeclaredRelationSortFallsBackToIdDesc(): void
    {
        $em = $this->em();
        $qb = (new QueryBuilder($em))->select('e')->from(\stdClass::class, 'e');
        $resource = $this->resourceFor($qb);

        $result = $resource->buildFilteredQueryBuilder($em, FieldCollection::make(), ['sort' => 'customer.email']);

        self::assertSame(['e.id DESC'], $this->orderByParts($result));
        self::assertSame([], $result->getDQLPart('join'));
    }

    public function testDeclaredRelationSortWithoutSetSortableFallsBackToIdDesc(): void
    {
        $em = $this->em();
        $qb = (new QueryBuilder($em))->select('e')->from(\stdClass::class, 'e');
        $fields = FieldCollection::make([
            TextField::make('customer.name'),
        ]);
        $resource = $this->resourceFor($qb);

        $result = $resource->buildFilteredQueryBuilder($em, $fields, ['sort' => 'customer.name']);

        self::assertSame(['e.id DESC'], $this->orderByParts($result));
    }

    public function testDeclaredSortableRelationSortHiddenFallsBackToIdDesc(): void
    {
        $em = $this->em();
        $qb = (new QueryBuilder($em))->select('e')->from(\stdClass::class, 'e');
        $fields = FieldCollection::make([
            TextField::make('customer.name')->setSortable()->hideWhen(fn () => true),
        ]);
        $resource = $this->resourceFor($qb);
        $resource->setSecurity($this->createMock(Security::class));

        $result = $resource->buildFilteredQueryBuilder($em, $fields, ['sort' => 'customer.name']);

        self::assertSame(['e.id DESC'], $this->orderByParts($result));
    }

    public function testDeclaredSortableRelationSortPermissionDeniedFallsBackToIdDesc(): void
    {
        $em = $this->em();
        $qb = (new QueryBuilder($em))->select('e')->from(\stdClass::class, 'e');
        $fields = FieldCollection::make([
            TextField::make('customer.name')->setSortable()->setPermission('ROLE_HR'),
        ]);
        $resource = $this->resourceFor($qb);
        $resource->setSecurity($this->deniedSecurity());

        $result = $resource->buildFilteredQueryBuilder($em, $fields, ['sort' => 'customer.name']);

        self::assertSame(['e.id DESC'], $this->orderByParts($result));
    }

    public function testInjectionStyleSortWithExtraOrderByFallsBackToIdDesc(): void
    {
        $em = $this->em();
        $qb = (new QueryBuilder($em))->select('e')->from(\stdClass::class, 'e');
        $fields = FieldCollection::make([
            TextField::make('customer.name')->setSortable(),
        ]);
        $resource = $this->resourceFor($qb);

        $result = $resource->buildFilteredQueryBuilder($em, $fields, ['sort' => 'customer.name, e.email']);

        self::assertSame(['e.id DESC'], $this->orderByParts($result));
    }

    public function testDeclaredSortableGrantedRelationSortOrdersByJoinedAlias(): void
    {
        $em = $this->em();
        $qb = (new QueryBuilder($em))->select('e')->from(\stdClass::class, 'e');
        $fields = FieldCollection::make([
            TextField::make('customer.name')->setSortable(),
        ]);
        $resource = $this->resourceFor($qb);

        $result = $resource->buildFilteredQueryBuilder($em, $fields, ['sort' => 'customer.name', 'dir' => 'ASC']);

        self::assertSame(['rel_customer.name ASC'], $this->orderByParts($result));
        self::assertCount(1, $result->getDQLPart('join')['e'] ?? []);
    }

    public function testDirectSortableFieldPermissionDeniedFallsBackToIdDesc(): void
    {
        $em = $this->em();
        $qb = (new QueryBuilder($em))->select('e')->from(\stdClass::class, 'e');
        $fields = FieldCollection::make([
            TextField::make('salary')->setSortable()->setPermission('ROLE_HR'),
        ]);
        $resource = $this->resourceFor($qb);
        $resource->setSecurity($this->deniedSecurity());

        $result = $resource->buildFilteredQueryBuilder($em, $fields, ['sort' => 'salary']);

        self::assertSame(['e.id DESC'], $this->orderByParts($result));
    }

    public function testDirectSortableGrantedFieldOrdersByField(): void
    {
        $em = $this->em();
        $qb = (new QueryBuilder($em))->select('e')->from(\stdClass::class, 'e');
        $fields = FieldCollection::make([
            TextField::make('name')->setSortable(),
        ]);
        $resource = $this->resourceFor($qb);
        $resource->setSecurity($this->createMock(Security::class));

        $result = $resource->buildFilteredQueryBuilder($em, $fields, ['sort' => 'name', 'dir' => 'ASC']);

        self::assertSame(['e.name ASC'], $this->orderByParts($result));
    }

    public function testBuildGenericDataQueryDirectSortableFieldPermissionDeniedFallsBackToIdDesc(): void
    {
        $fields = FieldCollection::make([
            TextField::make('salary')->setSortable()->setPermission('ROLE_HR'),
        ]);
        $resource = new class extends AbstractResource {
            public function getEntityClass(): string { return \stdClass::class; }
            public function configureFields(): FieldCollection { return FieldCollection::make(); }
            public function configureActions(): ActionCollection { return ActionCollection::make(); }
        };
        $resource->setSecurity($this->deniedSecurity());

        $query = $resource->buildGenericDataQuery($fields, ['sort' => 'salary']);

        self::assertSame(
            [['field' => 'e.id', 'direction' => 'DESC']],
            $query->getSorts(),
        );
    }

    public function testReorderableResourceHonorsUndeclaredReorderFieldSort(): void
    {
        $em = $this->em();
        $qb = (new QueryBuilder($em))->select('e')->from(\stdClass::class, 'e');
        $resource = $this->resourceFor($qb);
        $resource->reorderable();

        $result = $resource->buildFilteredQueryBuilder($em, FieldCollection::make(), ['sort' => 'position', 'dir' => 'ASC']);

        self::assertSame(['e.position ASC', 'e.id ASC'], $this->orderByParts($result));
    }
}
