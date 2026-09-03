<?php

declare(strict_types=1);

namespace LumineAdmin\Security;

use LumineAdmin\Resource\AbstractResource;

final readonly class AdminAuthorizationSubject
{
    public function __construct(
        public AbstractResource $resource,
        public ?object $record = null,
    ) {}
}
