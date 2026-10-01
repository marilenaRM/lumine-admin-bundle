<?php

declare(strict_types=1);

namespace LumineAdmin\Resource;

use Doctrine\Inflector\InflectorFactory;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\Proxy;
use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Action\ActionGroupCollection;
use LumineAdmin\Action\BulkActionCollection;
use LumineAdmin\Action\ModalActionCollection;
use LumineAdmin\Action\RowActionCollection;
use LumineAdmin\Attribute\AsAdminResource;
use LumineAdmin\Dashboard\Widget\StatsCard;
use LumineAdmin\Doctrine\LikePattern;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\DataProvider\Criteria\Combinator;
use LumineAdmin\DataProvider\Criteria\Comparison;
use LumineAdmin\DataProvider\Criteria\CompositeExpression;
use LumineAdmin\DataProvider\Criteria\Operator;
use LumineAdmin\DataProvider\DataProviderInterface;
use LumineAdmin\DataProvider\Doctrine\DoctrineDataQuery;
use LumineAdmin\DataProvider\GenericDataQuery;
use LumineAdmin\Filter\AbstractFilter;
use LumineAdmin\Filter\FilterCollection;
use LumineAdmin\Filter\FilterLayout;
use LumineAdmin\Infolist\Infolist;
use LumineAdmin\SoftDelete\SoftDeletableInterface;
use LumineAdmin\Table\TableGroupCollection;
use LumineAdmin\TableTab\TableTabCollection;
use Psr\Log\LoggerAwareInterface;
use Psr\Log\LoggerAwareTrait;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Contracts\Service\Attribute\Required;

abstract class AbstractResource implements LoggerAwareInterface
{
    use LoggerAwareTrait;
    private ?\Closure $badgeCallback = null;
    private string $badgeColor = 'primary';
    private bool $reorderable = false;
    private string $reorderField = 'position';
    private ?int $pollIntervalMs = null;
    /** @var list<string> */ private array $mercureTopics = [];
    protected bool $inlineModalEnabled = false;
    protected ?Security $security = null;
    protected ?EntityManagerInterface $em = null;
    protected ?DataProviderInterface $dataProvider = null;

    public function __construct() {}

    #[Required]
    public function setSecurity(Security $security): void
    {
        $this->security = $security;
    }

    #[Required]
    public function setEntityManager(EntityManagerInterface $em): void
    {
        $this->em = $em;
    }

    #[Required]
    public function setDataProvider(DataProviderInterface $dataProvider): void
    {
        $this->dataProvider = $dataProvider;
    }

    abstract public function getEntityClass(): string;
    abstract public function configureFields(): FieldCollection;
    abstract public function configureActions(): ActionCollection;

    public function configureInfolist(): ?Infolist
    {
        return null;
    }

    /**
     * Bundle capabilities this resource's pages demonstrate.
     *
     * Each descriptor is an associative array:
     *   - key:   stable identifier for the feature
     *   - label: translatable label (translation key or literal text)
     *   - doc:   optional URL to the related documentation page
     *
     * Returning an empty list (the default) renders no showcase callout, so the
     * hook is fully backward compatible.
     *
     * @return list<array{key: string, label: string, doc?: string}>
     */
    public function getShowcasedFeatures(): array
    {
        return [];
    }

    /**
     * Returns extra options merged into createForm() for the given operation.
     *
     * Override this method to pass validation groups or any other Symfony Form
     * options that differ between create and edit:
     *
     *   public function configureFormOptions(string $operation): array
     *   {
     *       return match ($operation) {
     *           'create' => ['validation_groups' => ['Default', 'create']],
     *           'edit'   => ['validation_groups' => ['Default', 'edit']],
     *           default  => [],
     *       };
     *   }
     *
     * @param string $operation One of 'create', 'edit', 'modal_create', 'modal_edit'
     * @return array<string, mixed>
     */
    public function configureFormOptions(string $operation): array
    {
        return [];
    }

    /**
     * @return bool|string|\Symfony\Component\ExpressionLanguage\Expression
     */
    public function canCreate(): bool|string|object
    {
        return true;
    }

    /**
     * @return bool|string|\Symfony\Component\ExpressionLanguage\Expression
     */
    public function canEdit(): bool|string|object
    {
        return true;
    }

    /**
     * @return bool|string|\Symfony\Component\ExpressionLanguage\Expression
     */
    public function canDelete(): bool|string|object
    {
        return true;
    }

    /**
     * @return bool|string|\Symfony\Component\ExpressionLanguage\Expression
     */
    public function canShow(): bool|string|object
    {
        return true;
    }

    public function canEditRecord(object $record): bool
    {
        return true;
    }

    public function canDeleteRecord(object $record): bool
    {
        return true;
    }

    /**
     * @return bool|string|\Symfony\Component\ExpressionLanguage\Expression
     */
    public function canForceDelete(): bool|string|object
    {
        return true;
    }

    public function canForceDeleteRecord(object $record): bool
    {
        return true;
    }

    public function canShowRecord(object $record): bool
    {
        return true;
    }

    public function configureFilters(): FilterCollection
    {
        return FilterCollection::make();
    }

    public function getFilterLayout(): FilterLayout
    {
        return FilterLayout::Inline;
    }

    /** @return list<StatsCard> */
    public function configureListWidgets(): array
    {
        return [];
    }

    public function configureTableTabs(): TableTabCollection
    {
        return TableTabCollection::make();
    }

    public function configureTableGroups(): TableGroupCollection
    {
        return TableGroupCollection::make();
    }

    public function configureBulkActions(): BulkActionCollection
    {
        return BulkActionCollection::make();
    }

    public function configureRowActions(): RowActionCollection
    {
        return RowActionCollection::make();
    }

    public function configureModalActions(): ModalActionCollection
    {
        return ModalActionCollection::make();
    }

    public function configureActionGroups(): ActionGroupCollection
    {
        return ActionGroupCollection::make();
    }

    /**
     * Names the inverse-side associations (OneToMany, inverse ManyToMany,
     * inverse OneToOne) AND the owning OneToOne associations the replicated
     * clone should duplicate or link, instead of having them emptied/refused.
     * A ManyToOne or an owning ManyToMany is always kept, by reference,
     * regardless of this list — listing one has no effect.
     *
     * An inverse-side OneToOne association left unlisted is set to null on
     * the clone, like an unlisted collection-valued association is emptied.
     *
     * This only applies when the owning OneToOne's join column is actually
     * unique according to the mapping (a single column with a true `unique`
     * flag, or, for a composite join, a table-level `<field>_uniq`
     * constraint): an owning OneToOne whose join column is NOT marked unique
     * — the common case being single-table inheritance (STI), where Doctrine
     * omits the flag by default, but not the only one, since an explicit
     * `unique: true` on an STI association still triggers this rule — is kept
     * by reference, like a ManyToOne, whether or not it is listed. Otherwise,
     * an owning OneToOne left unlisted is set to null if its join column is
     * nullable; if the join column is NOT NULL and holds a value, replication
     * is refused with a \LogicException (its join column is unique, so the
     * clone can neither share it nor be flushed with an empty value it does
     * not accept).
     *
     * A listed association's effect depends on its kind: a OneToMany or an
     * inverse OneToOne (owning side ManyToOne or OneToOne) has each related
     * record COPIED — a new instance with a generated identifier, re-pointed
     * at the clone, and persisted — one level deep; an inverse ManyToMany has
     * the clone LINKED to the same related records, without duplicating
     * anything; an owning OneToOne with a unique join column (nullable or
     * not) has its related record COPIED one level deep, the same way. See
     * docs/actions.md#replicateaction for the full rules (DEC-039, DEC-043).
     *
     * @return list<string>
     */
    public function configureReplicateFields(): array
    {
        return [];
    }

    /** @return list<class-string<\LumineAdmin\Relation\AbstractRelationManager>> */
    public function configureRelationManagers(): array
    {
        return [];
    }

    public function findDataCollection(): \Doctrine\ORM\QueryBuilder
    {
        return $this->em->getRepository($this->getEntityClass())->createQueryBuilder('e');
    }

    public function findDataItem(int|string $id): ?object
    {
        return $this->dataProvider->findOne($this->getEntityClass(), $id);
    }

    /**
     * Builds the blank record the create form is bound to.
     *
     * The default requires the entity class to be constructible with no
     * arguments; a resource whose record needs constructor arguments overrides
     * this. Implementations must not persist anything: the controller persists
     * through the data provider once the submitted form validates.
     */
    public function instantiateEntity(): object
    {
        $entityClass = $this->getEntityClass();

        return new $entityClass();
    }

    /**
     * The default reads getId(); a Stringable identifier, such as a Symfony Uuid or Ulid, is returned
     * as its string form, which is what findDataItem() later receives from the route.
     */
    public function getEntityIdentifier(object $entity): string|int
    {
        $id = $entity->getId() ?? throw new \LogicException(sprintf('Entity "%s" has no identifier.', $entity::class));

        return $id instanceof \Stringable ? (string) $id : $id;
    }

    public function getEntityLabel(object $entity): string
    {
        if (method_exists($entity, '__toString')) {
            $label = trim((string) $entity);
            if ($label !== '') {
                return $label;
            }
        }

        foreach (['name', 'title', 'label', 'number', 'code', 'reference', 'email'] as $property) {
            $getter = 'get' . ucfirst($property);
            if (!method_exists($entity, $getter)) {
                continue;
            }

            $value = $entity->{$getter}();
            if (\is_scalar($value) || $value instanceof \Stringable) {
                $label = trim((string) $value);
                if ($label !== '') {
                    return $label;
                }
            }
        }

        return '#' . $this->getEntityIdentifier($entity);
    }

    public function isSoftDeletable(): bool
    {
        $entityClass = $this->getEntityClass();
        if (is_a($entityClass, SoftDeletableInterface::class, true)) {
            return true;
        }
        $ref = new \ReflectionClass($entityClass);
        if (!$ref->hasProperty('deletedAt')) {
            return false;
        }
        $type = $ref->getProperty('deletedAt')->getType();
        if (!$type instanceof \ReflectionNamedType) {
            return false;
        }

        return $type->allowsNull() && in_array($type->getName(), [\DateTimeImmutable::class, \DateTimeInterface::class], true);
    }

    public function isEntityDeleted(object $entity): bool
    {
        if ($entity instanceof SoftDeletableInterface) {
            return $entity->getDeletedAt() !== null;
        }
        // Reflect the resource's declared entity class, not $entity's own runtime
        // class: a classic (non-lazy-ghost) Doctrine proxy's generated class body
        // carries none of the entity's own properties, so
        // hasProperty()/getProperty() on it report 'deletedAt' as not existing at
        // all, even though it is inherited from the real entity class. Reflecting
        // the real class and reading the value through the (possibly proxied)
        // $entity instance works for both a plain entity and any proxy of it.
        $ref = new \ReflectionClass($this->getEntityClass());
        if (!$ref->hasProperty('deletedAt')) {
            return false;
        }
        $prop = $ref->getProperty('deletedAt');
        // getValue() requires $entity to be an instance of the property's
        // declaring class: under single-table inheritance, this resource's
        // entity class may not be an ancestor of every row it is asked about
        // (a sibling subclass under the same parent), and getValue() throws
        // ReflectionException instead of returning a usable result.
        if (!$entity instanceof ($prop->getDeclaringClass()->getName())) {
            return false;
        }

        return $prop->getValue($entity) !== null;
    }

    public function softDelete(object $entity): void
    {
        if ($entity instanceof SoftDeletableInterface) {
            $entity->setDeletedAt(new \DateTimeImmutable());
            return;
        }
        $this->writeDeletedAt($entity, new \DateTimeImmutable());
    }

    public function restore(object $entity): void
    {
        if ($entity instanceof SoftDeletableInterface) {
            $entity->setDeletedAt(null);
            return;
        }
        $this->writeDeletedAt($entity, null);
    }

    private function writeDeletedAt(object $entity, ?\DateTimeImmutable $value): void
    {
        // Reflect the declared entity class: a Doctrine proxy is a subclass that cannot
        // see the parent's private property (same reason as isEntityDeleted()). An
        // uninitialized proxy is loaded first, or its lazy load would overwrite the write.
        if ($entity instanceof Proxy && !$entity->__isInitialized()) {
            $entity->__load();
        }
        (new \ReflectionClass($this->getEntityClass()))->getProperty('deletedAt')->setValue($entity, $value);
    }

    public function countDataCollection(): int
    {
        $qb = $this->findDataCollection();
        $alias = $this->resolveRootAlias($qb);

        if ($this->isSoftDeletable()) {
            $qb->andWhere($alias . '.deletedAt IS NULL');
        }

        return $this->dataProvider->countCollection(new DoctrineDataQuery($qb));
    }

    /**
     * On a reorderable() resource, an empty `sort` resolves to the reorder
     * field ascending, then identifier ascending (BKL-344, DEC-034). A
     * `sort` equal to getReorderField() is honored here even when
     * configureFields() does not declare that field, with the identifier
     * ascending as tie-break (BKL-331, DEC-029).
     *
     * @param array{q?: string, sort?: string, dir?: string, filters?: array<string, mixed>, showDeleted?: bool, tab?: string} $criteria
     */
    public function buildFilteredQueryBuilder(
        EntityManagerInterface $em,
        FieldCollection $fields,
        array $criteria,
    ): QueryBuilder {
        $idField = $em->getClassMetadata($this->getEntityClass())->getSingleIdentifierFieldName();
        $qb = $this->findDataCollection();
        $alias = $this->resolveRootAlias($qb);

        /** @var array<string, string> $joinRegistry */
        $joinRegistry = [];
        $ensureJoin = function (string $relation) use ($qb, $alias, &$joinRegistry): string {
            $key = $alias . '.' . $relation;
            if (!isset($joinRegistry[$key])) {
                $joinAlias = 'rel_' . $relation;
                $qb->leftJoin($key, $joinAlias);
                $joinRegistry[$key] = $joinAlias;
            }
            return $joinRegistry[$key];
        };

        if ($this->isSoftDeletable() && !($criteria['showDeleted'] ?? false)) {
            $qb->andWhere($alias . '.deletedAt IS NULL');
        }

        $activeTabName = (string) ($criteria['tab'] ?? '');
        if ($activeTabName !== '') {
            $tabs = $this->configureTableTabs();
            if ($tabs->has($activeTabName)) {
                $callback = $tabs->get($activeTabName)->getQueryCallback();
                if ($callback !== null) {
                    $callback($qb);
                }
            }
        }

        $q = trim($criteria['q'] ?? '');
        $searchableFields = $fields->getSearchableFields($this->security);
        if ($q !== '' && $searchableFields !== []) {
            $conditions = [];
            foreach ($searchableFields as $field) {
                $conditions[] = sprintf('LOWER(%s.%s) LIKE LOWER(:q) %s', $alias, $field->getName(), LikePattern::ESCAPE_CLAUSE);
            }
            $qb->andWhere(implode(' OR ', $conditions))->setParameter('q', LikePattern::contains($q));
        }

        $activeFilters = $criteria['filters'] ?? [];
        foreach ($this->configureFilters()->all() as $filter) {
            $value = $filter->extractFromFilters($activeFilters);
            if (!$filter->isEmpty($value)) {
                if ($filter instanceof AbstractFilter) {
                    $filterField = $filter->getField();
                    if (str_contains($filterField, '.')) {
                        [$relation, $relField] = explode('.', $filterField, 2);
                        $meta = $em->getClassMetadata($this->getEntityClass());
                        if ($meta->hasAssociation($relation)) {
                            $joinAlias = $ensureJoin($relation);
                            $filter = $filter->withAlias($joinAlias)->withField($relField);
                        } else {
                            continue;
                        }
                    } elseif ($filter->getAlias() === 'e') {
                        $filter = $filter->withAlias($alias);
                    }
                }
                $filter->apply(new DoctrineDataQuery($qb), $value);
            }
        }

        [$sort, $dir] = $this->resolveSort($criteria);
        if ($sort !== '') {
            if ($this->isReorderSort($sort)) {
                // BKL-331: the reorder field is honored whether or not configureFields() declares it (DEC-029).
                $qb->orderBy($alias . '.' . $sort, $dir)
                    ->addOrderBy($alias . '.' . $idField, 'ASC');
            } elseif ($this->isSortAllowed($fields, $sort)) {
                if (str_contains($sort, '.')) {
                    [$relation, $relField] = explode('.', $sort, 2);
                    $meta = $em->getClassMetadata($this->getEntityClass());
                    if ($meta->hasAssociation($relation)) {
                        $joinAlias = $ensureJoin($relation);
                        $qb->orderBy($joinAlias . '.' . $relField, $dir);
                    } else {
                        $qb->orderBy($alias . '.' . $idField, 'DESC');
                    }
                } else {
                    $qb->orderBy($alias . '.' . $sort, $dir);
                }
            } else {
                $qb->orderBy($alias . '.' . $idField, 'DESC');
            }
        } else {
            $qb->orderBy($alias . '.' . $idField, 'DESC');
        }

        return $qb;
    }

    /**
     * BKL-268: extracted from the near-identical blocks in
     * ResourceListComponent::buildGenericDataQuery() and the `$em === null`
     * branch of AdminController::export() (review-debt BKL-266, finding 3).
     * ORM-agnostic counterpart to {@see buildFilteredQueryBuilder()}, used when
     * no EntityManager is available: same soft-delete guard, OR/Contains
     * free-text search, filter loop, and sort resolution, expressed as a
     * neutral {@see GenericDataQuery} instead of a Doctrine QueryBuilder.
     *
     * Like buildFilteredQueryBuilder(), on a reorderable() resource an empty
     * `sort` resolves to the reorder field ascending, then identifier
     * ascending (BKL-344, DEC-034). Both methods also recognize the reorder
     * field itself: a `sort` equal to getReorderField() orders by that field,
     * then by identifier ascending, even when configureFields() does not
     * declare it (BKL-331, DEC-029).
     * Table tabs and relation filters/sorts (field containing '.') require a
     * Doctrine join and are unsupported on this path — same degradation as
     * before extraction.
     *
     * @param array{q?: string, sort?: string, dir?: string, filters?: array<string, mixed>, showDeleted?: bool} $criteria
     */
    public function buildGenericDataQuery(FieldCollection $fields, array $criteria): GenericDataQuery
    {
        $query = new GenericDataQuery($this->getEntityClass());

        if ($this->isSoftDeletable() && !($criteria['showDeleted'] ?? false)) {
            $query->where(new Comparison('e.deletedAt', Operator::IsNull));
        }

        $q = trim($criteria['q'] ?? '');
        $searchableFields = $fields->getSearchableFields($this->security);
        if ($q !== '' && $searchableFields !== []) {
            $conditions = [];
            foreach ($searchableFields as $field) {
                $conditions[] = new Comparison('e.' . $field->getName(), Operator::Contains, $q);
            }
            $query->where(new CompositeExpression(Combinator::Or, $conditions));
        }

        $activeFilters = $criteria['filters'] ?? [];
        foreach ($this->configureFilters()->all() as $filter) {
            $value = $filter->extractFromFilters($activeFilters);
            if (!$filter->isEmpty($value)) {
                $filter->apply($query, $value);
            }
        }

        [$sort, $dir] = $this->resolveSort($criteria);
        $applied = false;
        if ($sort !== '' && $this->isReorderSort($sort)) {
            // BKL-331: same rule as buildFilteredQueryBuilder() (DEC-029).
            $query->addSort('e.' . $sort, $dir);
            $query->addSort('e.id', 'ASC');
            $applied = true;
        } elseif ($sort !== '' && !str_contains($sort, '.') && $this->isSortAllowed($fields, $sort)) {
            $query->addSort('e.' . $sort, $dir);
            $applied = true;
        }
        if (!$applied) {
            $query->addSort('e.id', 'DESC');
        }

        return $query;
    }

    private function resolveRootAlias(QueryBuilder $qb): string
    {
        $rootAliases = $qb->getRootAliases();
        $alias = $rootAliases[0] ?? null;
        if ($alias === null || $alias === '') {
            throw new \LogicException(sprintf(
                'Resource "%s" returned a QueryBuilder from findDataCollection() without any usable root alias. The query builder must define a root entity (e.g. createQueryBuilder(\'product\')).',
                static::class,
            ));
        }

        return $alias;
    }

    public function poll(int $intervalMs): static
    {
        if ($this->mercureTopics !== [] || ($this->readAttribute()?->mercureTopics ?? []) !== []) {
            throw new \LogicException('Cannot use poll() and mercure() on the same resource. Choose one refresh strategy.');
        }
        if ($intervalMs < 5_000) {
            throw new \InvalidArgumentException('Poll interval must be at least 5000ms.');
        }
        $this->pollIntervalMs = $intervalMs;

        return $this;
    }

    public function getPollInterval(): ?int
    {
        return $this->pollIntervalMs;
    }

    public function mercure(string ...$topics): static
    {
        if ([] === $topics) {
            throw new \InvalidArgumentException('mercure() requires at least one topic.');
        }
        if ($this->pollIntervalMs !== null) {
            throw new \LogicException('Cannot use mercure() and poll() on the same resource. Choose one refresh strategy.');
        }
        if (\class_exists(\Symfony\Component\Mercure\HubInterface::class) === false) {
            throw new \LogicException('mercure() requires the Mercure hub. Install symfony/mercure-bundle (or symfony/ux-mercure) to use it.');
        }
        $this->mercureTopics = array_values($topics);

        return $this;
    }

    /** @return list<string> */
    public function getMercureTopics(): array
    {
        if ($this->mercureTopics !== []) {
            return $this->mercureTopics;
        }

        $attrTopics = $this->readAttribute()?->mercureTopics ?? [];
        if ($attrTopics === []) {
            return [];
        }

        if (\class_exists(\Symfony\Component\Mercure\HubInterface::class) === false) {
            throw new \LogicException('mercureTopics in #[AsAdminResource] requires the Mercure hub. Install symfony/mercure-bundle (or symfony/ux-mercure) to use it.');
        }
        if ($this->pollIntervalMs !== null) {
            throw new \LogicException('Cannot use mercureTopics and poll() on the same resource. Choose one refresh strategy.');
        }

        return $attrTopics;
    }

    public function inlineModal(): static
    {
        $this->inlineModalEnabled = true;

        return $this;
    }

    public function isInlineModal(): bool
    {
        return $this->inlineModalEnabled;
    }

    public function reorderable(string $field = 'position'): static
    {
        $this->reorderable = true;
        $this->reorderField = $field;

        return $this;
    }

    public function isReorderable(): bool
    {
        return $this->reorderable;
    }

    public function getReorderField(): string
    {
        return $this->reorderField;
    }

    private function isReorderSort(string $sort): bool
    {
        return $this->isReorderable() && $sort === $this->getReorderField();
    }

    // BKL-362: a sort is honored only for a field declared in configureFields()
    // that is sortable, not hidden and permission-granted — same rule as
    // FieldCollection::getSortableFields(), including for a dotted relation path.
    private function isSortAllowed(FieldCollection $fields, string $sort): bool
    {
        return $fields->has($sort) && \in_array($fields->get($sort), $fields->getSortableFields($this->security), true);
    }

    /**
     * Resolves `sort`/`dir` from $criteria, applying the reorderable default:
     * an empty `sort` on a reorderable() resource resolves to the reorder
     * field ascending, whatever `dir` says (BKL-344, DEC-034, amends
     * DEC-029). Any other `sort` value is returned as-is, normalized.
     *
     * @param array{sort?: string, dir?: string} $criteria
     *
     * @return array{0: string, 1: 'ASC'|'DESC'}
     */
    private function resolveSort(array $criteria): array
    {
        $sort = (string) ($criteria['sort'] ?? '');
        if ($sort === '' && $this->isReorderable()) {
            return [$this->getReorderField(), 'ASC'];
        }

        $dir = strtoupper((string) ($criteria['dir'] ?? 'ASC')) === 'DESC' ? 'DESC' : 'ASC';

        return [$sort, $dir];
    }

    protected function setBadge(callable $callback): self
    {
        $this->badgeCallback = $callback(...);

        return $this;
    }

    protected function setBadgeColor(string $color): self
    {
        $this->badgeColor = $color;

        return $this;
    }

    public function resolveBadgeColor(): string
    {
        return $this->badgeColor;
    }

    public function resolveBadge(): int
    {
        if ($this->badgeCallback === null) {
            return 0;
        }

        try {
            return (int) ($this->badgeCallback)($this->em);
        } catch (\Throwable $e) {
            $this->logger?->warning('resolveBadge() threw an exception in resource "{resource}": {message}', [
                'resource' => static::class,
                'message' => $e->getMessage(),
                'exception' => $e,
            ]);

            return 0;
        }
    }

    public function getLabel(): string
    {
        return $this->getPluralLabel();
    }

    public function getPluralLabel(): string
    {
        $attr = $this->readAttribute();

        if ($attr !== null && $attr->pluralLabel !== '') {
            return $attr->pluralLabel;
        }

        if ($attr !== null && $attr->label !== '') {
            return $attr->label;
        }

        $shortName = (new \ReflectionClass($this))->getShortName();
        $name = preg_replace('/Resource$/', '', $shortName) ?? $shortName;

        return InflectorFactory::create()->build()->pluralize($name);
    }

    public function getSlug(): string
    {
        $attr = $this->readAttribute();
        if ($attr !== null && $attr->slug !== '') {
            return $attr->slug;
        }

        $entityShortName = (new \ReflectionClass($this->getEntityClass()))->getShortName();
        return strtolower($entityShortName);
    }

    public function getIcon(): string
    {
        return $this->readAttribute()?->icon ?? 'squares-2x2';
    }

    public function getOrder(): int
    {
        return $this->readAttribute()?->order ?? 0;
    }

    public function getPerPage(): int
    {
        $perPage = $this->readAttribute()?->perPage ?? 15;
        if ($perPage < 1) {
            throw new \LogicException(sprintf('Resource "%s" must configure a positive per-page value.', static::class));
        }

        return $perPage;
    }

    public function isGloballySearchable(): bool
    {
        return false;
    }

    /** @return list<string> */
    public function configureGlobalSearchFields(): array
    {
        return [];
    }

    private function readAttribute(): ?AsAdminResource
    {
        $attrs = (new \ReflectionClass($this))->getAttributes(AsAdminResource::class);
        return $attrs !== [] ? $attrs[0]->newInstance() : null;
    }
}
