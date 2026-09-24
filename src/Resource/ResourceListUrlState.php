<?php

declare(strict_types=1);

namespace LumineAdmin\Resource;

use LumineAdmin\Field\GroupableFieldInterface;
use Symfony\Bundle\SecurityBundle\Security;

/** @internal */
final readonly class ResourceListUrlState
{
    /** @param array<string, mixed> $filters */
    public function __construct(
        private string $q = '',
        private string $sort = '',
        private string $dir = 'ASC',
        private int $page = 1,
        private array $filters = [],
        private bool $showDeleted = false,
        private string $tab = '',
        private string $groupBy = '',
        private string $groupDir = 'asc',
    ) {
    }

    /** @param array<string, mixed> $query */
    public static function fromQuery(array $query, AbstractResource $resource, Security $security): self
    {
        $q = is_scalar($query['q'] ?? null) ? trim((string) $query['q']) : '';
        $dir = is_scalar($query['dir'] ?? null) && strtoupper((string) $query['dir']) === 'DESC' ? 'DESC' : 'ASC';
        $page = is_numeric($query['page'] ?? null) ? max(1, (int) $query['page']) : 1;
        $showDeleted = $resource->isSoftDeletable()
            && filter_var($query['showDeleted'] ?? false, \FILTER_VALIDATE_BOOLEAN);

        $sort = self::resolveSort($query['sort'] ?? null, $resource, $security);
        $tab = self::resolveTab($query['tab'] ?? null, $resource);
        $groupBy = self::resolveGroupBy($query['groupBy'] ?? null, $resource);
        $groupDir = is_scalar($query['groupDir'] ?? null) && strtolower((string) $query['groupDir']) === 'desc' ? 'desc' : 'asc';
        $filters = self::resolveFilters($query['filters'] ?? null, $resource);

        return new self(
            q: $q,
            sort: $sort,
            dir: $dir,
            page: $page,
            filters: $filters,
            showDeleted: $showDeleted,
            tab: $tab,
            groupBy: $groupBy,
            groupDir: $groupDir,
        );
    }

    private static function resolveSort(mixed $raw, AbstractResource $resource, Security $security): string
    {
        if (!is_scalar($raw)) {
            return '';
        }
        $sort = (string) $raw;
        if ($sort === '') {
            return '';
        }
        if ($resource->isReorderable() && $sort === $resource->getReorderField()) {
            return $sort;
        }
        $fields = $resource->configureFields();
        if ($fields->has($sort)) {
            $field = $fields->get($sort);
            if (
                $field->isSortable()
                && !$field->isHidden($security)
                && $fields->isFieldPermissionGranted($field, $security)
            ) {
                return $sort;
            }
        }

        return '';
    }

    private static function resolveTab(mixed $raw, AbstractResource $resource): string
    {
        if (!is_scalar($raw)) {
            return '';
        }
        $tab = (string) $raw;

        return $tab !== '' && $resource->configureTableTabs()->has($tab) ? $tab : '';
    }

    private static function resolveGroupBy(mixed $raw, AbstractResource $resource): string
    {
        if (!is_scalar($raw)) {
            return '';
        }
        $groupBy = (string) $raw;
        if ($groupBy === '') {
            return '';
        }
        $fields = $resource->configureFields();
        if (!$fields->has($groupBy)) {
            return '';
        }
        $field = $fields->get($groupBy);

        return $field instanceof GroupableFieldInterface && $field->isGroupable() ? $groupBy : '';
    }

    /** @return array<string, mixed> */
    private static function resolveFilters(mixed $raw, AbstractResource $resource): array
    {
        if (!is_array($raw)) {
            return [];
        }

        $filters = [];
        foreach ($resource->configureFilters()->all() as $filter) {
            $value = $filter->extractFromFilters($raw);
            if ($filter->isEmpty($value)) {
                continue;
            }
            $name = $filter->getName();
            foreach ($raw as $key => $rawValue) {
                if ($key === $name || str_starts_with((string) $key, $name . '_')) {
                    $filters[$key] = $rawValue;
                }
            }
        }

        return $filters;
    }

    /** @return array{q: string, sort: string, dir: string, filters: array<string, mixed>, showDeleted: bool, tab: string} */
    public function toCriteria(): array
    {
        return [
            'q' => $this->q,
            'sort' => $this->sort,
            'dir' => $this->dir,
            'filters' => $this->filters,
            'showDeleted' => $this->showDeleted,
            'tab' => $this->tab,
        ];
    }

    /** @return array<string, mixed> */
    public function toQuery(): array
    {
        $query = [];
        if ($this->q !== '') {
            $query['q'] = $this->q;
        }
        if ($this->sort !== '') {
            $query['sort'] = $this->sort;
            $query['dir'] = $this->dir;
        }
        if ($this->page > 1) {
            $query['page'] = $this->page;
        }
        if ($this->filters !== []) {
            $query['filters'] = $this->filters;
        }
        if ($this->showDeleted) {
            $query['showDeleted'] = 1;
        }
        if ($this->tab !== '') {
            $query['tab'] = $this->tab;
        }
        if ($this->groupBy !== '') {
            $query['groupBy'] = $this->groupBy;
            if ($this->groupDir !== 'asc') {
                $query['groupDir'] = $this->groupDir;
            }
        }

        return $query;
    }
}
