<?php

declare(strict_types=1);

namespace LumineAdmin\Form\EventListener;

use LumineAdmin\Field\FieldInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\Form\Event\SubmitEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\PropertyAccess\Exception\AccessException;
use Symfony\Component\PropertyAccess\PropertyAccessorInterface;

/**
 * @internal
 *
 * Recomputes every withComputedFrom() field once the submitted values have been mapped
 * onto the entity, and writes the result back onto it (BKL-352). AbstractField disables
 * computed fields, so Symfony's DataMapper never maps them: FormEvents::SUBMIT fires after
 * mapFormsToData() but before FormEvents::POST_SUBMIT, where validation runs, so the object
 * already holds every submitted value and validation sees the recomputed one.
 */
final class ComputedFieldListener implements EventSubscriberInterface
{
    /** @param list<FieldInterface> $fields the fields the form was built from */
    public function __construct(
        private readonly array $fields,
        private readonly PropertyAccessorInterface $accessor,
    ) {}

    public static function getSubscribedEvents(): array
    {
        return [FormEvents::SUBMIT => 'recompute'];
    }

    public function recompute(SubmitEvent $event): void
    {
        $data = $event->getData();
        if (!is_object($data)) {
            return;
        }

        $computedFields = array_values(array_filter($this->fields, static fn (FieldInterface $field): bool => $field->isComputed()));
        if ($computedFields === []) {
            return;
        }

        // Read every watched value off the object before writing anything, so a computed
        // field watching another computed field sees that field's previous stored value
        // rather than a value recomputed earlier in this same pass.
        $values = [];
        foreach ($computedFields as $field) {
            foreach ($field->getComputedWatchFields() as $name) {
                if (array_key_exists($name, $values)) {
                    continue;
                }

                if (!$this->accessor->isReadable($data, $name)) {
                    continue;
                }

                try {
                    $values[$name] = $this->accessor->getValue($data, $name);
                } catch (AccessException) {
                    // Defensive: the default accessor's isReadable() already rules this
                    // out, but a custom PropertyAccessorInterface need not do the same.
                }
            }
        }

        foreach ($computedFields as $field) {
            if (!$this->accessor->isWritable($data, $field->getName())) {
                continue;
            }

            $this->accessor->setValue($data, $field->getName(), $field->computeValue($values));
        }
    }
}
