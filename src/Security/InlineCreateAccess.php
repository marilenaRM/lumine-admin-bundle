<?php

declare(strict_types=1);

namespace LumineAdmin\Security;

use LumineAdmin\Action\ConditionalActionInterface;
use LumineAdmin\Field\FieldInterface;
use LumineAdmin\Field\RelationField;
use LumineAdmin\Registry\ResourceRegistry;
use LumineAdmin\Resource\AbstractResource;
use Symfony\Bundle\SecurityBundle\Security;

/**
 * Single source of truth for "may the current user inline-create a record of this resource?" (BKL-386).
 *
 * The inline-create endpoint answers 403 from denialReason(), and the entity forms drop the '+' button of
 * RelationField::withAllowCreate() from the same answer (create/edit/relation forms and modal CRUD through
 * AdminController::buildEntityForm(), modal action forms through AdminController::buildModalActionForm(),
 * and InlineCreateController::buildInlineCreateForm()), so the button and the endpoint cannot disagree.
 * The checks are those of the create page (AdminController::denyUnauthorizedAction()): the voter's
 * LUMINE_ADMIN_CREATE decision, the only place the resource's canCreate hook is evaluated (by ResourcePermissionVoter, or by an
 * application voter that overrides it; DEC-049), the "create" action being configured, its requireRole(), and its
 * visibleWhen()/disabledWhen() with a null subject. Only the order differs (the voter is asked before the action
 * is looked up), which changes the denial message when several checks fail, never the outcome (see DEC-048).
 * This partially supersedes DEC-042's "no shared authorization service" for the inline-create path only; the
 * other create entry points keep their own copies.
 *
 * Stateless on purpose: nothing is memoised, so there is nothing to reset on worker runtimes.
 */
final class InlineCreateAccess
{
    private const BUTTON_ATTRIBUTES = ['data-lumine-inline-create', 'data-lumine-inline-create-resource-slug'];

    public function __construct(
        private readonly Security $security,
        private readonly ResourceRegistry $registry,
    ) {}

    /**
     * @return string|null null when the current user may create, otherwise the reason of the denial
     */
    public function denialReason(AbstractResource $resource): ?string
    {
        $slug = $resource->getSlug();

        if (!$this->security->isGranted(AdminPermission::Create->value, new AdminAuthorizationSubject($resource))) {
            return sprintf('Access denied for admin permission "%s" on resource "%s".', AdminPermission::Create->value, $slug);
        }

        $actions = $resource->configureActions();
        if (!$actions->has('create')) {
            return sprintf('Action "create" is not configured for resource "%s".', $slug);
        }

        $createAction = $actions->get('create');

        $requiredRole = $createAction->getRequiredRole();
        if ($requiredRole !== null && !$this->security->isGranted($requiredRole)) {
            return sprintf('Access denied: the role "%s" is required to create resource "%s".', $requiredRole, $slug);
        }

        // Null subject, exactly like AdminController: a create has no record yet.
        if ($createAction instanceof ConditionalActionInterface && (!$createAction->isVisible(null) || $createAction->isDisabled(null))) {
            return sprintf('Action "create" is not available in the current state for resource "%s".', $slug);
        }

        return null;
    }

    /**
     * Removes the '+' button attributes from the form options of a relation field whose target resource
     * the current user cannot create; every other field and option is returned untouched.
     *
     * @param array<string, mixed> $options the result of $field->getFormOptions()
     *
     * @return array<string, mixed>
     */
    public function withoutUnauthorizedInlineCreate(FieldInterface $field, array $options): array
    {
        if (!$field instanceof RelationField || !$field->isInlineCreate()) {
            return $options;
        }

        $slug = $field->getInlineCreateResourceSlug();
        if ($this->registry->has($slug) && $this->denialReason($this->registry->getBySlug($slug)) === null) {
            return $options;
        }

        if (isset($options['attr']) && is_array($options['attr'])) {
            $options['attr'] = array_diff_key($options['attr'], array_flip(self::BUTTON_ATTRIBUTES));
            if ($options['attr'] === []) {
                unset($options['attr']);
            }
        }

        return $options;
    }
}
