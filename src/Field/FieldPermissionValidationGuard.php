<?php

declare(strict_types=1);

namespace LumineAdmin\Field;

use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Validator\Exception\ValidatorException;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final class FieldPermissionValidationGuard
{
    public function __construct(
        private readonly Security $security,
        private readonly ?ValidatorInterface $validator,
        private readonly bool $debug,
    ) {}

    /** @param array<string, mixed> $formOptions */
    public function assertNoUnfixableViolation(FieldCollection $collection, object $entity, array $formOptions): void
    {
        if (!$this->debug || null === $this->validator) {
            return;
        }

        $groups = $formOptions['validation_groups'] ?? null;
        if (\is_string($groups)) {
            $groups = [$groups];
        }
        // A Closure, a GroupSequence or a mixed array cannot be resolved statically
        // here; skip rather than risk a false positive on groups we can't evaluate.
        if (null !== $groups && !$this->isStaticGroupList($groups)) {
            return;
        }

        foreach ($collection->getPermissionDeniedFormFields($this->security) as $field) {
            // A field name need not be a mapped property, and an application that enables
            // framework.validator.property_metadata_existence_check makes that throw rather
            // than return nothing. Never turn a working page into a 500 over a diagnostic.
            try {
                $violations = $this->validator->validateProperty($entity, $field->getName(), $groups);
            } catch (ValidatorException) {
                continue;
            }

            if (0 === \count($violations)) {
                continue;
            }

            $messages = [];
            foreach ($violations as $violation) {
                $messages[] = sprintf('"%s"', (string) $violation->getMessage());
            }

            throw new FieldPermissionValidationConflictException(sprintf(
                'Field "%s" is excluded from the form because its setPermission() is not granted to the current user, but %s::$%s still fails validation with its current value: %s. The form can never be submitted and no visible field can correct it. Give the property a default that satisfies its constraints, scope the constraint to a validation group excluded by AbstractResource::configureFormOptions(), or drop the field permission.',
                $field->getName(),
                $entity::class,
                $field->getName(),
                implode(' ', $messages),
            ));
        }
    }

    private function isStaticGroupList(mixed $groups): bool
    {
        return \is_array($groups) && [] === array_filter($groups, static fn (mixed $group): bool => !\is_string($group));
    }
}
