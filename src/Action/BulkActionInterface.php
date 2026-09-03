<?php

declare(strict_types=1);

namespace LumineAdmin\Action;

use LumineAdmin\DataProvider\DataProviderInterface;
use LumineAdmin\Resource\AbstractResource;

interface BulkActionInterface
{
    public function getName(): string;
    public function getLabel(): string;
    public function getIcon(): string;
    public function getRequiredRole(): string|object|null;

    /** @param list<string> $ids */
    public function execute(array $ids, DataProviderInterface $dataProvider, AbstractResource $resource): void;
}
