<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Fixtures\Admin\ImportExport;

use LumineAdmin\Tests\Application\Entity\User;
use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Action\ImportAction;
use LumineAdmin\Attribute\AsAdminResource;
use LumineAdmin\DataProvider\DataProviderInterface;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\TextField;
use LumineAdmin\Resource\AbstractResource;

#[AsAdminResource(label: 'Batch Failing User Import', slug: 'user-import-batch-failing', order: 1004)]
final class BatchFailingUserImportResource extends AbstractResource
{
    public function getEntityClass(): string
    {
        return User::class;
    }

    public function configureFields(): FieldCollection
    {
        return FieldCollection::make([
            TextField::make('name'),
        ]);
    }

    public function configureActions(): ActionCollection
    {
        return ActionCollection::make([
            ImportAction::make()
                ->withColumns(['name', 'email'])
                ->withChunkSize(1)
                ->withHandler($this->createUser(...)),
        ]);
    }

    private function createUser(array $row, DataProviderInterface $provider): ?string
    {
        $provider->persist((new User())
            ->setName($row['name'])
            ->setEmail($row['email'])
            ->setPassword('')
            ->setRoles([])
        );

        return null;
    }
}
