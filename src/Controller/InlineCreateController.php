<?php

declare(strict_types=1);

namespace LumineAdmin\Controller;

use Doctrine\ORM\EntityManagerInterface;
use LumineAdmin\DataProvider\DataProviderInterface;
use LumineAdmin\Action\ConditionalActionInterface;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\FieldPermissionValidationGuard;
use LumineAdmin\Form\EventListener\ComputedFieldListener;
use LumineAdmin\Registry\ResourceRegistry;
use LumineAdmin\Resource\AbstractResource;
use LumineAdmin\Security\AdminAuthorizationSubject;
use LumineAdmin\Security\AdminPermission;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PropertyAccess\PropertyAccessorInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

final class InlineCreateController extends AbstractController
{
    public function __construct(
        private readonly ResourceRegistry $registry,
        private readonly DataProviderInterface $dataProvider,
        // BKL-264: optional so the container boots without doctrine/orm; only
        // used for Doctrine-specific error recovery (clear()).
        private readonly ?EntityManagerInterface $em,
        private readonly Security $sfSecurity,
        #[Autowire(param: 'lumine_admin.security')]
        private readonly array $securityConfig,
        private readonly TranslatorInterface $translator,
        private readonly PropertyAccessorInterface $accessor,
        private readonly FieldPermissionValidationGuard $fieldPermissionValidationGuard,
    ) {}

    public function inlineCreateForm(string $resourceSlug, Request $request): Response
    {
        $this->denyAccessUnlessGranted($this->securityConfig['guard_role']);

        if (!$this->registry->has($resourceSlug)) {
            throw $this->createNotFoundException(sprintf('Resource "%s" not found.', $resourceSlug));
        }

        $resource = $this->registry->getBySlug($resourceSlug);

        $this->denyInlineCreateAccess($resource, $resourceSlug);

        $entity = $resource->instantiateEntity();

        $collection = $resource->configureFields();
        $formFields = $collection->getFormFields($this->sfSecurity);
        $form = $this->buildInlineCreateForm($resource, $collection, $entity, $resourceSlug);

        return $this->render('@LumineAdmin/resource/inline_create_form.html.twig', [
            'form' => $form,
            'resource' => $resource,
            'formFields' => $formFields,
        ]);
    }

    public function inlineCreateSubmit(string $resourceSlug, Request $request): Response
    {
        $this->denyAccessUnlessGranted($this->securityConfig['guard_role']);

        if (!$this->registry->has($resourceSlug)) {
            throw $this->createNotFoundException(sprintf('Resource "%s" not found.', $resourceSlug));
        }

        $resource = $this->registry->getBySlug($resourceSlug);

        $this->denyInlineCreateAccess($resource, $resourceSlug);

        $entity = $resource->instantiateEntity();

        $collection = $resource->configureFields();
        $formFields = $collection->getFormFields($this->sfSecurity);
        $form = $this->buildInlineCreateForm($resource, $collection, $entity, $resourceSlug);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $this->dataProvider->persist($entity);
                $this->dataProvider->flush();
            } catch (\LogicException|\InvalidArgumentException $e) {
                $this->addFlash('error', $e->getMessage());
                $this->em?->clear();

                return $this->render('@LumineAdmin/resource/inline_create_form.html.twig', [
                    'form' => $form,
                    'resource' => $resource,
                    'formFields' => $formFields,
                ], new Response(status: Response::HTTP_UNPROCESSABLE_ENTITY));
            } catch (\Exception $e) {
                $this->addFlash('error', $this->translator->trans('flash.modal_action_error', [], 'LumineAdminBundle'));
                $this->em?->clear();

                return $this->render('@LumineAdmin/resource/inline_create_form.html.twig', [
                    'form' => $form,
                    'resource' => $resource,
                    'formFields' => $formFields,
                ], new Response(status: Response::HTTP_UNPROCESSABLE_ENTITY));
            }

            $id = $resource->getEntityIdentifier($entity);
            $label = $resource->getEntityLabel($entity);

            return new JsonResponse(['id' => $id, 'label' => $label], Response::HTTP_CREATED);
        }

        return $this->render('@LumineAdmin/resource/inline_create_form.html.twig', [
            'form' => $form,
            'resource' => $resource,
            'formFields' => $formFields,
        ], new Response(status: Response::HTTP_UNPROCESSABLE_ENTITY));
    }

    /**
     * Mirrors the create checks of AdminController::denyUnauthorizedAction($resource, 'create')
     * and ReactiveFormController::isResourceActionGranted() (DEC-042: no shared service).
     * InlineCreateControllerTest::testCreateEntryPointsAgreeOnAccess guards this copy against
     * drift from the create page and the inline modal create dialog (BKL-377);
     * ReactiveFormControllerTest covers the reactive twin.
     */
    private function denyInlineCreateAccess(AbstractResource $resource, string $resourceSlug): void
    {
        if (!$this->sfSecurity->isGranted(AdminPermission::Create->value, new AdminAuthorizationSubject($resource))) {
            throw $this->createAccessDeniedException(sprintf(
                'Access denied for admin permission "%s" on resource "%s".',
                AdminPermission::Create->value,
                $resourceSlug,
            ));
        }

        $canCreate = $resource->canCreate();
        if ($canCreate === false) {
            throw $this->createAccessDeniedException(sprintf('Creation is not allowed for resource "%s".', $resourceSlug));
        }
        if (is_string($canCreate)) {
            $this->denyAccessUnlessGranted($canCreate);
        }

        $actions = $resource->configureActions();
        if (!$actions->has('create')) {
            throw $this->createAccessDeniedException(sprintf('Action "create" is not configured for resource "%s".', $resourceSlug));
        }

        $createAction = $actions->get('create');

        $requiredRole = $createAction->getRequiredRole();
        if ($requiredRole !== null) {
            $this->denyAccessUnlessGranted($requiredRole);
        }

        // Null subject, exactly like AdminController: a create has no record yet.
        if ($createAction instanceof ConditionalActionInterface && (!$createAction->isVisible(null) || $createAction->isDisabled(null))) {
            throw $this->createAccessDeniedException(sprintf('Action "create" is not available in the current state for resource "%s".', $resourceSlug));
        }
    }

    private function buildInlineCreateForm(object $resource, FieldCollection $collection, object $entity, string $resourceSlug): FormInterface
    {
        // Same options as the modal CRUD create dialog, with the precedence of
        // AdminController::buildEntityForm(): the controller's own keys win (BKL-328).
        $options = array_merge($resource->configureFormOptions('modal_create'), [
            'attr' => ['novalidate' => 'novalidate'],
            'action' => $this->generateUrl('admin_inline_create_submit', ['resourceSlug' => $resourceSlug]),
        ]);

        $this->fieldPermissionValidationGuard->assertNoUnfixableViolation($collection, $entity, $options);

        $builder = $this->createFormBuilder($entity, $options);

        $formFields = $collection->getFormFields($this->sfSecurity);
        foreach ($formFields as $field) {
            $fieldOptions = $field->getFormOptions();
            if ($field->isReadOnly($this->sfSecurity)) {
                $fieldOptions['disabled'] = true;
            }
            $builder->add($field->getName(), $field->getFormType(), $fieldOptions);
        }

        $builder->addEventSubscriber(new ComputedFieldListener($formFields, $this->accessor));

        return $builder->getForm();
    }
}
