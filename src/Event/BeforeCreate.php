<?php

declare(strict_types=1);

namespace LumineAdmin\Event;

use LumineAdmin\Resource\AbstractResource;
use Symfony\Contracts\EventDispatcher\Event;

final class BeforeCreate extends Event
{
    public function __construct(
        public readonly object $entity,
        public readonly AbstractResource $resource,
    ) {}
}
