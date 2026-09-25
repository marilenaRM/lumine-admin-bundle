<?php

declare(strict_types=1);

namespace LumineAdmin\Action;

use LumineAdmin\DataProvider\DataProviderInterface;
use LumineAdmin\Resource\AbstractResource;

final class BulkDeleteAction implements BulkActionInterface, BuiltInBulkActionInterface
{
    use ConditionalActionTrait;

    private string|object|null $requiredRole = null;

    private function __construct() {}

    public static function make(): static
    {
        return new static();
    }

    public function requireRole(string|object $role): static
    {
        $this->requiredRole = $role;
        return $this;
    }

    public function getName(): string { return 'bulk_delete'; }
    public function getLabel(): string { return 'bulk.delete_selection'; }
    public function getIcon(): string { return 'trash'; }
    public function getRequiredRole(): string|object|null { return $this->requiredRole; }

    public function execute(array $ids, DataProviderInterface $dataProvider, AbstractResource $resource): void
    {
        $softDeletable = $resource->isSoftDeletable();
        // Resolve through the resource, like the controller's filter: a resource whose
        // getEntityIdentifier()/findDataItem() resolve by something other than the primary
        // key must see the same record here as in the authorization check.
        foreach ($ids as $id) {
            $entity = $resource->findDataItem($id);
            if ($entity === null) {
                continue;
            }
            if ($softDeletable) {
                $resource->softDelete($entity);
            } else {
                $dataProvider->remove($entity);
            }
        }
    }
}
