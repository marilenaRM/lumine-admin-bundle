<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Application\EventSubscriber;

use LumineAdmin\Tests\Application\Entity\Order;
use LumineAdmin\Tests\Application\Entity\OrderStatus;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsDoctrineListener;
use Doctrine\ORM\Event\PreUpdateEventArgs;
use Doctrine\ORM\Events;
use LumineAdmin\Notification\NotificationService;
use Symfony\Component\HttpFoundation\Exception\SessionNotFoundException;

/**
 * Pushes a notification when an order transitions to the cancelled status.
 *
 * Demonstrates BKL-260: `OrderResource::cancelOrder` (a ModalAction) only
 * receives `($record, $data, DataProviderInterface $dataProvider)` in its
 * `before()`/`after()` hooks — DataProviderInterface is ORM-agnostic by
 * design and has no route to application services such as
 * NotificationService. Listening on the Doctrine `preUpdate` event instead
 * reaches the fully-wired container and reliably catches every status
 * transition to `Cancelled`, regardless of which action or code path
 * triggered it.
 */
#[AsDoctrineListener(event: Events::preUpdate)]
final class OrderCancellationNotifier
{
    public function __construct(
        private readonly NotificationService $notificationService,
    ) {
    }

    public function preUpdate(PreUpdateEventArgs $args): void
    {
        $order = $args->getObject();

        if (!$order instanceof Order || !$args->hasChangedField('status')) {
            return;
        }

        // Doctrine reads an `enumType` column through its backing value, so
        // the changeset holds strings (e.g. 'cancelled'), never the enum
        // instance itself. The entity, however, already carries the new
        // value as a real enum at this point in preUpdate.
        if (OrderStatus::Cancelled !== $order->getStatus()) {
            return;
        }

        // Already-cancelled orders never re-enter this branch: `status` would
        // not appear in the changeset unless its value actually changes.
        try {
            $this->notificationService->push(
                sprintf('Order #%d was cancelled.', $order->getId() ?? 0),
                'warning',
            );
        } catch (SessionNotFoundException) {
            // No HTTP session available (e.g. CLI fixtures, console commands).
            // The notification is a UX nicety, not a domain requirement — the
            // order cancellation itself must not fail because of it.
        }
    }
}
