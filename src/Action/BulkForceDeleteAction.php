<?php

declare(strict_types=1);

namespace LumineAdmin\Action;

use LumineAdmin\DataProvider\DataProviderInterface;
use LumineAdmin\Resource\AbstractResource;

final class BulkForceDeleteAction implements BulkActionInterface, BuiltInBulkActionInterface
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

    public function getName(): string { return 'bulk_force_delete'; }
    public function getLabel(): string { return 'bulk.force_delete_selection'; }
    public function getIcon(): string { return 'trash'; }
    public function getRequiredRole(): string|object|null { return $this->requiredRole; }

    public function execute(array $ids, DataProviderInterface $dataProvider, AbstractResource $resource): void
    {
        if (!$resource->isSoftDeletable()) {
            throw new \LogicException('ForceDelete requires a soft-deletable resource.');
        }
        // Resolve through the resource, like the controller's filter, instead of a
        // primary-key findOne(): a resource with a custom getEntityIdentifier() (e.g.
        // `code`) would otherwise let the checkbox value for a trashed record collide
        // with the PK of an unrelated live one.
        foreach ($ids as $id) {
            $entity = $resource->findDataItem($id);
            if ($entity === null || !$resource->isEntityDeleted($entity)) {
                continue;
            }
            $dataProvider->remove($entity);
        }
    }
}
