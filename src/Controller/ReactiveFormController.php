<?php

declare(strict_types=1);

namespace LumineAdmin\Controller;

use LumineAdmin\Action\ConditionalActionInterface;
use LumineAdmin\Registry\ResourceRegistry;
use LumineAdmin\Relation\AbstractRelationManager;
use LumineAdmin\Resource\AbstractResource;
use LumineAdmin\Security\AdminAuthorizationSubject;
use LumineAdmin\Security\AdminPermission;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

final class ReactiveFormController extends AbstractController
{
    public function __construct(
        private readonly ResourceRegistry $registry,
        private readonly Security $sfSecurity,
        #[Autowire(param: 'lumine_admin.security')]
        private readonly array $security,
    ) {}

    public function compute(Request $request): JsonResponse
    {
        $this->denyAccessUnlessGranted($this->security['guard_role']);

        $body = json_decode($request->getContent(), true);

        if (!is_array($body) || !isset($body['resourceSlug'], $body['formValues'])) {
            return new JsonResponse(['error' => 'Missing resourceSlug or formValues.'], Response::HTTP_BAD_REQUEST);
        }

        $resourceSlug = $body['resourceSlug'];
        $formValues = $body['formValues'];
        $relationship = $body['relationship'] ?? null;

        if (!is_string($resourceSlug) || !is_array($formValues) || ($relationship !== null && !is_string($relationship))) {
            return new JsonResponse(['error' => 'Invalid payload types.'], Response::HTTP_BAD_REQUEST);
        }

        if (!$this->registry->has($resourceSlug)) {
            return new JsonResponse(['error' => sprintf('Resource "%s" not found.', $resourceSlug)], Response::HTTP_NOT_FOUND);
        }

        $resource = $this->registry->getBySlug($resourceSlug);

        if ($relationship !== null) {
            if (!$this->sfSecurity->isGranted(AdminPermission::Edit->value, new AdminAuthorizationSubject($resource))) {
                throw $this->createAccessDeniedException(sprintf('Access denied to the computed fields of resource "%s".', $resourceSlug));
            }

            $rm = $this->resolveRelationManager($resource, $relationship);
            if ($rm === null) {
                return new JsonResponse(['error' => sprintf('Relation manager "%s" not found.', $relationship)], Response::HTTP_NOT_FOUND);
            }

            if (!$this->isRelationActionGranted($rm, 'create') && !$this->isRelationActionGranted($rm, 'edit')) {
                throw $this->createAccessDeniedException(sprintf('Access denied to the computed fields of resource "%s".', $resourceSlug));
            }

            $fields = $rm->configureFields()->getFormFields($this->sfSecurity);
        } else {
            if (!$this->isResourceActionGranted($resource, 'create', AdminPermission::Create)
                && !$this->isResourceActionGranted($resource, 'edit', AdminPermission::Edit)
            ) {
                throw $this->createAccessDeniedException(sprintf('Access denied to the computed fields of resource "%s".', $resourceSlug));
            }

            $fields = $resource->configureFields()->getFormFields($this->sfSecurity);
        }

        $results = [];

        foreach ($fields as $field) {
            if ($field->isComputed()) {
                $results[$field->getName()] = $field->computeValue($formValues);
            }
        }

        return new JsonResponse(['results' => $results]);
    }

    // Twin of AdminController::resolveRelationManager(), duplicated on purpose (see DEC-041):
    // this controller has no access to AdminController's private helper.
    private function resolveRelationManager(AbstractResource $resource, string $relationship): ?AbstractRelationManager
    {
        foreach ($resource->configureRelationManagers() as $rmClass) {
            $rm = new $rmClass();
            if ($rm->getRelationship() === $relationship) {
                return $rm;
            }
        }

        return null;
    }

    // Boolean mirror, at resource level, of AdminController::denyUnauthorizedAction() (see
    // DEC-042): this endpoint receives no record, so it only checks whether the action is
    // configured, grants the matching AdminPermission and its requireRole(), and (for
    // 'create') is not conditionally hidden or disabled.
    private function isResourceActionGranted(AbstractResource $resource, string $actionName, AdminPermission $permission): bool
    {
        $actions = $resource->configureActions();

        if (!$actions->has($actionName)) {
            return false;
        }

        if (!$this->sfSecurity->isGranted($permission->value, new AdminAuthorizationSubject($resource))) {
            return false;
        }

        $action = $actions->get($actionName);
        $requiredRole = $action->getRequiredRole();
        if ($requiredRole !== null && !$this->isGranted($requiredRole)) {
            return false;
        }

        if ('create' === $actionName
            && $action instanceof ConditionalActionInterface
            && (!$action->isVisible(null) || $action->isDisabled(null))
        ) {
            return false;
        }

        return true;
    }

    // Boolean mirror, at resource level, of AdminController::denyUnauthorizedRelationAction()
    // (see DEC-042), minus the parent-permission check performed by the caller: this endpoint
    // receives no record, so it only checks whether the action is configured on the relation
    // manager, grants its requireRole() and (for 'create') is not conditionally hidden or disabled.
    private function isRelationActionGranted(AbstractRelationManager $rm, string $actionName): bool
    {
        $actions = $rm->configureActions();

        if (!$actions->has($actionName)) {
            return false;
        }

        $action = $actions->get($actionName);
        $requiredRole = $action->getRequiredRole();
        if ($requiredRole !== null && !$this->isGranted($requiredRole)) {
            return false;
        }

        if ('create' === $actionName
            && $action instanceof ConditionalActionInterface
            && (!$action->isVisible(null) || $action->isDisabled(null))
        ) {
            return false;
        }

        return true;
    }
}
