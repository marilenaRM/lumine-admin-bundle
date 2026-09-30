<?php

declare(strict_types=1);

namespace LumineAdmin\Controller;

use Doctrine\ORM\EntityManagerInterface;
use LumineAdmin\Action\ActionInterruptedException;
use LumineAdmin\Action\BadgeCapableInterface;
use LumineAdmin\Action\BulkDeleteAction;
use LumineAdmin\Action\BulkForceDeleteAction;
use LumineAdmin\Action\ConditionalActionInterface;
use LumineAdmin\Action\ExportAction;
use LumineAdmin\Action\LifecycleActionInterface;
use LumineAdmin\Action\ModalActionCollection;
use LumineAdmin\Dashboard\DashboardRegistry;
use LumineAdmin\Dashboard\Filter\DashboardFilters;
use LumineAdmin\Dashboard\Widget\AbstractTableWidget;
use LumineAdmin\Dashboard\Widget\ResolvableWidgetInterface;
use LumineAdmin\Field\AbstractField;
use LumineAdmin\Field\AvatarField;
use LumineAdmin\Field\BooleanField;
use LumineAdmin\Field\BuilderField;
use LumineAdmin\Field\ChoiceField;
use LumineAdmin\Field\EnumField;
use LumineAdmin\Field\RepeaterField;
use LumineAdmin\Field\FileField;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\FieldInterface;
use LumineAdmin\Field\FieldPermissionValidationGuard;
use LumineAdmin\Field\FormSectionBuilder;
use LumineAdmin\Form\EventListener\ComputedFieldListener;
use LumineAdmin\Infolist\InfolistRenderer;
use LumineAdmin\Infolist\Infolist;
use LumineAdmin\Navigation\NavigationResolver;
use LumineAdmin\Page\AdminPageRegistry;
use LumineAdmin\Event\AfterCreate;

use LumineAdmin\Event\AfterDelete;
use LumineAdmin\Event\AfterReplicate;
use LumineAdmin\Event\AfterUpdate;
use LumineAdmin\Event\BeforeCreate;
use LumineAdmin\Event\BeforeDelete;
use LumineAdmin\Event\BeforeReplicate;
use LumineAdmin\Event\BeforeUpdate;
use LumineAdmin\DataProvider\DataProviderInterface;
use LumineAdmin\DataProvider\Doctrine\DoctrineDataQuery;
use LumineAdmin\DataProvider\Doctrine\DoctrineResourceMetadata;
use LumineAdmin\Registry\ResourceRegistry;
use LumineAdmin\Relation\AbstractRelationManager;
use LumineAdmin\Resource\AbstractResource;
use LumineAdmin\Resource\ResourceListUrlState;
use LumineAdmin\Security\AdminAuthorizationSubject;
use LumineAdmin\Security\AdminPermission;
use LumineAdmin\Security\InlineCreateAccess;
use LumineAdmin\Security\LocalRedirectPath;
use LumineAdmin\Service\ExportService;
use LumineAdmin\Service\ImportService;
use Psr\Container\ContainerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\DependencyInjection\Attribute\AutowireLocator;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\PropertyAccess\PropertyAccessorInterface;
use Symfony\Component\Translation\TranslatableMessage;
use Symfony\Contracts\Translation\TranslatableInterface;
use Symfony\Contracts\Translation\TranslatorInterface;
use Symfony\UX\Icons\IconRendererInterface;

final class AdminController extends AbstractController
{
    public function __construct(
        private readonly ResourceRegistry $registry,
        private readonly DashboardRegistry $dashboardRegistry,
        // BKL-264: optional so the container boots without doctrine/orm. Core
        // reads/writes route through $dataProvider; the remaining Doctrine-only
        // features (export/import/replicate/relations/dashboard widgets) are
        // null-guarded and respond 501 when $em is null.
        private readonly ?EntityManagerInterface $em,
        private readonly DataProviderInterface $dataProvider,
        private readonly PropertyAccessorInterface $accessor,
        private readonly TranslatorInterface $translator,
        private readonly Security $sfSecurity,
        #[Autowire(param: 'lumine_admin.security')]
        private readonly array $security,
        #[Autowire('%kernel.project_dir%')]
        private readonly string $projectDir,
        private readonly EventDispatcherInterface $eventDispatcher,
        #[Autowire(param: 'lumine_admin.events')]
        private readonly array $eventsConfig,
        private readonly AdminPageRegistry $pageRegistry,
        // BKL-266: export/import are now provider-based and registered
        // unconditionally, so these are never null at runtime. Kept nullable so
        // the boot-without-doctrine DI compilation test (CustomDataProviderTest,
        // which strips their definitions) still compiles.
        private readonly ?ExportService $exportService,
        private readonly ?ImportService $importService,
        private readonly NavigationResolver $navigationResolver,
        private readonly FormSectionBuilder $formSectionBuilder,
        private readonly FieldPermissionValidationGuard $fieldPermissionValidationGuard,
        private readonly InfolistRenderer $infolistRenderer,
        #[AutowireLocator('lumine_admin.widget')]
        private readonly ContainerInterface $widgetLocator,
        private readonly InlineCreateAccess $inlineCreateAccess,
        private readonly ?IconRendererInterface $iconRenderer = null,
    ) {}

    public function page(string $pageRouteName): Response
    {
        $this->denyAccessUnlessGranted($this->security['guard_role']);

        $page = $this->pageRegistry->get($pageRouteName);
        if (null !== $page->getRole()) {
            $this->denyAccessUnlessGranted($page->getRole());
        }

        return $this->render($page->getTemplate(), array_merge($page->getContext(), [
            'page' => $page,
            'navigationGroups' => $this->resolveNavigation(),
        ]));
    }

    public function dashboard(Request $request, ?string $slug = null): Response
    {
        $this->denyAccessUnlessGranted($this->security['guard_role']);

        if ($slug !== null) {
            $dashboard = $this->dashboardRegistry->getBySlug($slug);
            if (null === $dashboard) {
                throw $this->createNotFoundException(sprintf('Dashboard "%s" not found.', $slug));
            }
        } else {
            $dashboard = $this->dashboardRegistry->get();
        }

        if ($dashboard !== null) {
            $requiredRole = $dashboard->getRequiredRole();
            if ($requiredRole !== null) {
                $this->denyAccessUnlessGranted($requiredRole);
            }
        }

        $resources = $this->navigationResolver->getNavigableResources();
        $navigationGroups = $this->resolveNavigation();

        if ($dashboard !== null) {
            $filterDefinitions = $dashboard->configureFilters();
            $filters = $filterDefinitions !== []
                ? DashboardFilters::fromRequest($request->query->all(), $filterDefinitions)
                : null;

            $widgets = $this->resolveWidgets($dashboard->configureWidgets());
            // BKL-264: dashboard widgets aggregate through the EntityManager;
            // without doctrine/orm they render unresolved rather than fatal.
            foreach ($widgets as $widget) {
                if ($this->em !== null && $widget instanceof ResolvableWidgetInterface) {
                    $widget->resolve($this->em, $filters);
                }
                if ($this->em !== null && $widget instanceof AbstractTableWidget) {
                    $widget->resolveRows($this->em, $this->registry, $this->accessor, $this->translator, $filters);
                }
            }

            return $this->render('@LumineAdmin/dashboard.html.twig', [
                'widgets' => $widgets,
                'filters' => $filterDefinitions,
                'filterOptions' => $this->navigationResolver->resolveFilterOptions($filterDefinitions),
                'activeFilters' => $filters,
                'resources' => $resources,
                'navigationGroups' => $navigationGroups,
                'currentDashboard' => $dashboard,
                'dashboard_title' => $dashboard->getTitle(),
                'dashboard_subtitle' => $dashboard->getSubtitle(),
            ]);
        }

        $stats = [];
        foreach ($resources as $resource) {
            $stats[$resource->getSlug()] = $resource->countDataCollection();
        }

        return $this->render('@LumineAdmin/dashboard.html.twig', [
            'resources' => $resources,
            'stats' => $stats,
            'navigationGroups' => $navigationGroups,
            'dashboard_title' => 'nav.dashboard',
            'dashboard_subtitle' => 'dashboard.subtitle',
        ]);
    }

    public function list(string $resourceSlug, Request $request): Response
    {
        $this->denyAccessUnlessGranted($this->security['guard_role']);

        $resource = $this->getResource($resourceSlug);
        $this->denyResourcePermission(AdminPermission::List, $resource);

        return $this->render('@LumineAdmin/resource/list.html.twig', [
            'resource' => $resource,
            'resources' => $this->registry->all(),
            'navigationGroups' => $this->resolveNavigation(),
            'actions' => $resource->configureActions(),
        ]);
    }

    public function reorder(string $resourceSlug, Request $request): JsonResponse
    {
        $this->denyAccessUnlessGranted($this->security['guard_role']);

        $resource = $this->getResource($resourceSlug);

        if (!$resource->isReorderable()) {
            return new JsonResponse(['error' => 'Not reorderable.'], 422);
        }

        if (!$this->isResourceGranted(AdminPermission::Edit, $resource)) {
            throw $this->createAccessDeniedException(sprintf(
                'Access denied for admin permission "%s" on resource "%s".',
                AdminPermission::Edit->value,
                $resource->getSlug(),
            ));
        }

        $token = $request->headers->get('X-CSRF-Token', '');
        if (!$this->isCsrfTokenValid('reorder.' . $resourceSlug, $token)) {
            return new JsonResponse(['error' => 'Invalid CSRF token.'], 422);
        }

        $data = json_decode((string) $request->getContent(), true);
        $ids = $data['ids'] ?? null;
        if (!\is_array($ids) || $ids === []) {
            return new JsonResponse(['error' => 'Invalid payload.'], 422);
        }

        $field = $resource->getReorderField();

        foreach (array_values($ids) as $position => $id) {
            $entity = $resource->findDataItem($id);
            if (null === $entity) {
                continue;
            }
            if (!$this->isResourceGranted(AdminPermission::Edit, $resource, $entity)) {
                continue;
            }
            $this->accessor->setValue($entity, $field, $position + 1);
        }

        $this->dataProvider->flush();

        return new JsonResponse([], 200);
    }

    public function new(string $resourceSlug, Request $request): Response
    {
        $this->denyAccessUnlessGranted($this->security['guard_role']);

        $resource = $this->getResource($resourceSlug);
        $this->denyUnauthorizedAction($resource, 'create');

        $entity = $resource->instantiateEntity();
        $fieldCollection = $resource->configureFields();
        $oldUploadFilenames = [];
        $form = $this->buildEntityForm($fieldCollection, $entity, $resource, 'create');
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->finalizeFileUploads($form, $fieldCollection, $entity, $oldUploadFilenames);
            $dispatchCreate = $this->shouldDispatch('create');
            if ($dispatchCreate) {
                $beforeCreate = new BeforeCreate($entity, $resource);
                $this->eventDispatcher->dispatch($beforeCreate);
                if ($beforeCreate->isPropagationStopped()) {
                    return $this->render('@LumineAdmin/resource/new.html.twig', [
                        'resource' => $resource,
                        'resources' => $this->registry->all(),
                        'form' => $form,
                        'fieldSections' => $this->buildFormSections($fieldCollection),
                        'navigationGroups' => $this->resolveNavigation(),
                    ]);
                }
            }
            $this->dataProvider->persist($entity);
            $this->dataProvider->flush();
            if ($dispatchCreate) {
                $this->eventDispatcher->dispatch(new AfterCreate($entity, $resource));
            }
            $this->addFlash('success', $this->translator->trans('flash.created', ['%label%' => $this->translator->trans($resource->getLabel())], 'LumineAdminBundle'));

            $redirectToken = $request->request->getString('_redirect', 'list');
            return $this->resolvePostSubmitRedirect($redirectToken, $resourceSlug, $entity, $resource, $resource->configureActions()->has('show'));
        }

        return $this->render('@LumineAdmin/resource/new.html.twig', [
            'resource' => $resource,
            'resources' => $this->registry->all(),
            'form' => $form,
            'fieldSections' => $this->buildFormSections($fieldCollection),
            'navigationGroups' => $this->resolveNavigation(),
        ]);
    }

    public function show(string $resourceSlug, int|string $id, Request $request): Response
    {
        $this->denyAccessUnlessGranted($this->security['guard_role']);

        $resource = $this->getResource($resourceSlug);
        $this->denyUnauthorizedAction($resource, 'show');

        $entity = $this->findEntityOrThrow($resource, $id);
        $entityId = $resource->getEntityIdentifier($entity);
        $listState = ResourceListUrlState::fromQuery($request->query->all(), $resource, $this->sfSecurity);
        ['prev' => $prevId, 'next' => $nextId] = $this->findAdjacentRecords($resource, $entity, $listState);
        $this->denyConditionalAction($resource->configureActions()->get('show'), $entity);
        $this->denyResourcePermission(AdminPermission::View, $resource, $entity);

        $fieldSections = [];
        $values = [];
        $infolistSections = null;
        $infolist = $resource->configureInfolist();
        if (null === $infolist) {
            $fieldCollection = $resource->configureFields();
            $detailFields = $fieldCollection->getDetailFields($this->sfSecurity);
            $this->wireFieldTranslator($detailFields);
            $fieldSections = $this->buildDetailSections($fieldCollection);

            foreach ($detailFields as $field) {
                try {
                    $raw = $this->accessor->getValue($entity, $field->getName());
                } catch (\Throwable) {
                    $raw = null;
                }
                if ($field instanceof AvatarField && $field->getNameField() !== null) {
                    try {
                        $nameValue = $this->accessor->getValue($entity, $field->getNameField());
                    } catch (\Throwable) {
                        $nameValue = null;
                    }
                    $values[$field->getName()] = $field->renderAvatar($raw, $nameValue);
                } else {
                    $values[$field->getName()] = method_exists($field, 'renderDetailValue')
                        ? $field->renderDetailValue($raw)
                        : $field->renderValue($raw);
                }
            }
        } else {
            $infolistSections = $this->infolistRenderer->buildSections($infolist, $entity);
        }

        $rms = array_map(fn (string $class): AbstractRelationManager => new $class(), $resource->configureRelationManagers());
        foreach ($rms as $rm) {
            $this->getRelationAssociationMapping($resource, $rm);
        }
        $this->eagerLoadRelationships($entity, array_map(fn (AbstractRelationManager $rm): string => $rm->getRelationship(), $rms));
        $relationManagers = [];
        foreach ($rms as $rm) {
            $rows = $this->getRelatedEntities($entity, $rm->getRelationship());
            $relationManagers[] = [
                'manager'      => $rm,
                'relationship' => $rm->getRelationship(),
                'label'        => $rm->getLabel(),
                'fields'       => $rm->configureFields()->getListFields($this->sfSecurity),
                'actions'      => $rm->configureActions(),
                'actionStates' => $this->buildRelationActionStates($rm, $resource, $entity, $rows),
                'rows'         => $rows,
            ];
        }

        $modalActions = ModalActionCollection::make(array_values(array_filter(
            $resource->configureModalActions()->all(),
            fn ($action): bool => (null === $action->getRequiredRole() || $this->isGranted($action->getRequiredRole()))
                && $action->isVisible($entity),
        )));
        $modalActionDisabled = [];
        foreach ($modalActions as $modalAction) {
            $modalActionDisabled[$modalAction->getName()] = $modalAction->isDisabled($entity);
        }
        $actions = $resource->configureActions();
        $canEdit = $actions->has('edit')
            && (null === $actions->get('edit')->getRequiredRole() || $this->isGranted($actions->get('edit')->getRequiredRole()))
            && $this->isConditionalActionAvailable($actions->get('edit'), $entity)
            && $this->isResourceGranted(AdminPermission::Edit, $resource, $entity);
        $canDelete = $actions->has('delete')
            && (null === $actions->get('delete')->getRequiredRole() || $this->isGranted($actions->get('delete')->getRequiredRole()))
            && $this->isConditionalActionAvailable($actions->get('delete'), $entity)
            && $this->isResourceGranted(AdminPermission::Delete, $resource, $entity);
        $canReplicate = $actions->has('replicate')
            && (null === $actions->get('replicate')->getRequiredRole() || $this->isGranted($actions->get('replicate')->getRequiredRole()))
            && $this->isConditionalActionAvailable($actions->get('replicate'), $entity)
            && $this->isResourceGranted(AdminPermission::Replicate, $resource, $entity)
            && $this->isCreateActionGranted($resource);

        $actionBadges = [];
        foreach ($resource->configureActions()->all() as $action) {
            if ($action instanceof BadgeCapableInterface && $action->hasBadge()) {
                $actionBadges[$action->getName()] = $action->resolveBadge($this->dataProvider);
            }
        }

        return $this->render('@LumineAdmin/resource/show.html.twig', [
            'resource' => $resource,
            'resources' => $this->registry->all(),
            'entity' => $entity,
            'entityId' => $entityId,
            'fieldSections' => $fieldSections,
            'infolistSections' => $infolistSections,
            'values' => $values,
            'navigationGroups' => $this->resolveNavigation(),
            'relationManagers' => $relationManagers,
            'canEdit' => $canEdit,
            'canDelete' => $canDelete,
            'canReplicate' => $canReplicate,
            'modalActions' => $modalActions,
            'modalActionDisabled' => $modalActionDisabled,
            'actionBadges' => $actionBadges,
            'prevId' => $prevId,
            'nextId' => $nextId,
            'listQuery' => $listState->toQuery(),
        ]);
    }

    public function edit(string $resourceSlug, int|string $id, Request $request): Response
    {
        $this->denyAccessUnlessGranted($this->security['guard_role']);

        $resource = $this->getResource($resourceSlug);
        $this->denyUnauthorizedAction($resource, 'edit');

        $entity = $this->findEntityOrThrow($resource, $id);
        $this->denyConditionalAction($resource->configureActions()->get('edit'), $entity);
        $this->denyResourcePermission(AdminPermission::Edit, $resource, $entity);

        $fieldCollection = $resource->configureFields();
        $oldUploadFilenames = $this->snapshotFileFieldValues($fieldCollection, $entity);
        $form = $this->buildEntityForm($fieldCollection, $entity, $resource, 'edit');
        $form->handleRequest($request);
        $hasShowAction = $resource->configureActions()->has('show');

        $entityId = $resource->getEntityIdentifier($entity);
        $listState = ResourceListUrlState::fromQuery($request->query->all(), $resource, $this->sfSecurity);
        ['prev' => $prevId, 'next' => $nextId] = $this->findAdjacentRecords($resource, $entity, $listState);
        $editActions = $resource->configureActions();
        $canDelete = $editActions->has('delete')
            && (null === $editActions->get('delete')->getRequiredRole() || $this->isGranted($editActions->get('delete')->getRequiredRole()))
            && $this->isConditionalActionAvailable($editActions->get('delete'), $entity)
            && $this->isResourceGranted(AdminPermission::Delete, $resource, $entity);
        $canReplicate = $editActions->has('replicate')
            && (null === $editActions->get('replicate')->getRequiredRole() || $this->isGranted($editActions->get('replicate')->getRequiredRole()))
            && $this->isConditionalActionAvailable($editActions->get('replicate'), $entity)
            && $this->isResourceGranted(AdminPermission::Replicate, $resource, $entity)
            && $this->isCreateActionGranted($resource);
        $rms = array_map(fn (string $class): AbstractRelationManager => new $class(), $resource->configureRelationManagers());
        foreach ($rms as $rm) {
            $this->getRelationAssociationMapping($resource, $rm);
        }
        $this->eagerLoadRelationships($entity, array_map(fn (AbstractRelationManager $rm): string => $rm->getRelationship(), $rms));
        $relationManagers = [];
        foreach ($rms as $rm) {
            $rows = $this->getRelatedEntities($entity, $rm->getRelationship());
            $relationManagers[] = [
                'manager'      => $rm,
                'relationship' => $rm->getRelationship(),
                'label'        => $rm->getLabel(),
                'fields'       => $rm->configureFields()->getListFields($this->sfSecurity),
                'actions'      => $rm->configureActions(),
                'rows'         => $rows,
            ];
        }

        $withActionStates = fn (): array => array_map(
            fn (array $panel): array => $panel + ['actionStates' => $this->buildRelationActionStates($panel['manager'], $resource, $entity, $panel['rows'])],
            $relationManagers,
        );

        $actionBadges = [];
        foreach ($resource->configureActions()->all() as $action) {
            if ($action instanceof BadgeCapableInterface && $action->hasBadge()) {
                $actionBadges[$action->getName()] = $action->resolveBadge($this->dataProvider);
            }
        }

        if ($form->isSubmitted() && $form->isValid()) {
            $this->finalizeFileUploads($form, $fieldCollection, $entity, $oldUploadFilenames);
            $dispatchUpdate = $this->shouldDispatch('update');
            if ($dispatchUpdate) {
                $beforeUpdate = new BeforeUpdate($entity, $resource);
                $this->eventDispatcher->dispatch($beforeUpdate);
                if ($beforeUpdate->isPropagationStopped()) {
                    return $this->render('@LumineAdmin/resource/edit.html.twig', [
                        'resource' => $resource,
                        'resources' => $this->registry->all(),
                        'form' => $form,
                        'entity' => $entity,
                        'entityId' => $entityId,
                        'fieldSections' => $this->buildFormSections($fieldCollection),
                        'navigationGroups' => $this->resolveNavigation(),
                        'redirectPath' => $this->getLocalRedirectPath($request),
                        'hasShowAction' => $hasShowAction,
                        'relationManagers' => $withActionStates(),
                        'canDelete' => $canDelete,
                        'canReplicate' => $canReplicate,
                        'actionBadges' => $actionBadges,
                        'prevId' => $prevId,
                        'nextId' => $nextId,
                        'listQuery' => $listState->toQuery(),
                    ]);
                }
            }
            $this->dataProvider->flush();
            if ($dispatchUpdate) {
                $this->eventDispatcher->dispatch(new AfterUpdate($entity, $resource));
            }
            $this->addFlash('success', $this->translator->trans('flash.updated', ['%label%' => $this->translator->trans($resource->getLabel())], 'LumineAdminBundle'));

            if (($redirectPath = $this->getLocalRedirectPath($request)) !== null) {
                return $this->redirect($redirectPath);
            }

            $redirectToken = $request->request->getString('_redirect', 'list');
            return $this->resolvePostSubmitRedirect($redirectToken, $resourceSlug, $entity, $resource, $hasShowAction);
        }

        return $this->render('@LumineAdmin/resource/edit.html.twig', [
            'resource' => $resource,
            'resources' => $this->registry->all(),
            'form' => $form,
            'entity' => $entity,
            'entityId' => $entityId,
            'fieldSections' => $this->buildFormSections($fieldCollection),
            'navigationGroups' => $this->resolveNavigation(),
            'redirectPath' => $this->getLocalRedirectPath($request),
            'hasShowAction' => $hasShowAction,
            'relationManagers' => $withActionStates(),
            'canDelete' => $canDelete,
            'canReplicate' => $canReplicate,
            'actionBadges' => $actionBadges,
            'prevId' => $prevId,
            'nextId' => $nextId,
            'listQuery' => $listState->toQuery(),
        ]);
    }

    public function export(string $resourceSlug, Request $request): Response
    {
        $this->denyAccessUnlessGranted($this->security['guard_role']);

        $resource = $this->getResource($resourceSlug);

        $this->denyResourcePermission(AdminPermission::Export, $resource);

        $actions = $resource->configureActions();
        if (!$actions->has('export')) {
            throw $this->createAccessDeniedException('Action "export" is not configured for this resource.');
        }

        $action = $actions->get('export');
        if (!$action instanceof ExportAction) {
            throw new \LogicException(sprintf('Action "export" must be an instance of %s.', ExportAction::class));
        }

        $requiredRole = $action->getRequiredRole();
        if ($requiredRole !== null) {
            $this->denyAccessUnlessGranted($requiredRole);
        }

        $this->denyConditionalAction($action);

        $format = $request->query->getString('format', 'csv');
        if (!$action->hasFormat($format)) {
            throw $this->createNotFoundException(sprintf('Export format "%s" is not allowed for this resource.', $format));
        }

        $allFields = $resource->configureFields();
        $fields = $allFields->getListFields($this->sfSecurity);
        $this->wireFieldTranslator($fields);

        $criteria = [
            'q' => $request->query->getString('q'),
            'sort' => $request->query->getString('sort'),
            'dir' => $request->query->getString('dir', 'ASC'),
            'filters' => $request->query->all('filters'),
            'showDeleted' => $request->query->getBoolean('showDeleted'),
            'tab' => $request->query->getString('tab'),
        ];

        if ($this->em !== null && !$this->em->getMetadataFactory()->isTransient($resource->getEntityClass())) {
            $query = new DoctrineDataQuery($resource->buildFilteredQueryBuilder($this->em, $allFields, $criteria));
        } else {
            // BKL-266: agnostic export query (no doctrine/orm). BKL-268: delegates
            // to AbstractResource::buildGenericDataQuery(), shared with the neutral
            // list path; tab narrowing and relation filters/sorts require Doctrine
            // and are unsupported here (documented degradation).
            // BKL-275: also routed here when the resource's entity is transient.
            $query = $resource->buildGenericDataQuery($allFields, $criteria);
        }

        if ($format === 'xlsx') {
            return $this->exportService->streamXlsx($query, $fields, $resource->getSlug());
        }

        return $this->exportService->streamCsv($query, $fields, $resource->getSlug());
    }

    /** @param iterable<FieldInterface> $fields */
    private function wireFieldTranslator(iterable $fields): void
    {
        foreach ($fields as $field) {
            if ($field instanceof BooleanField || $field instanceof ChoiceField || $field instanceof RepeaterField || $field instanceof EnumField || $field instanceof BuilderField) {
                $field->withTranslator($this->translator);
            }
            if ($this->iconRenderer !== null && $field instanceof AbstractField) {
                $field->withIconRenderer($this->iconRenderer);
            }
        }
    }

    public function import(string $resourceSlug, Request $request): Response
    {
        $this->denyAccessUnlessGranted($this->security['guard_role']);

        $resource = $this->getResource($resourceSlug);
        $actions = $resource->configureActions();

        if (!$actions->has('import')) {
            throw $this->createAccessDeniedException('Action "import" is not configured for this resource.');
        }

        $this->denyResourcePermission(AdminPermission::Import, $resource);

        $action = $actions->get('import');
        if (!$action instanceof \LumineAdmin\Action\ImportAction) {
            throw new \LogicException(sprintf('Action "import" must be an instance of %s.', \LumineAdmin\Action\ImportAction::class));
        }

        $requiredRole = $action->getRequiredRole();
        if ($requiredRole !== null) {
            $this->denyAccessUnlessGranted($requiredRole);
        }

        $this->denyConditionalAction($action);

        $importAction = $action;
        $results = null;

        if ($request->isMethod('POST')) {
            if (!$this->isCsrfTokenValid('import_' . $resourceSlug, $request->request->getString('_token'))) {
                throw $this->createAccessDeniedException('Invalid CSRF token.');
            }

            $file = $request->files->get('csv_file');
            $allowedMimeTypes = ['text/csv', 'text/plain', 'application/csv', 'application/vnd.ms-excel'];
            if ($file !== null && $file->isValid() && \in_array($file->getMimeType(), $allowedMimeTypes, true)) {
                $results = $this->importService->processCsvImport($importAction, $file->getPathname());
                if ($results['success'] > 0) {
                    $this->addFlash('success', $this->translator->trans(
                        'flash.import_done',
                        ['%count%' => $results['success']],
                        'LumineAdminBundle'
                    ));
                }
            } else {
                $results = ['total' => 0, 'success' => 0, 'errors' => [[
                    'line' => null,
                    'message' => new TranslatableMessage('import.error.invalid_file', domain: 'LumineAdminBundle'),
                ]]];
            }
        }

        return $this->render('@LumineAdmin/resource/import.html.twig', [
            'resource' => $resource,
            'resources' => $this->registry->all(),
            'results' => $results,
            'navigationGroups' => $this->resolveNavigation(),
        ]);
    }

    public function bulkAction(string $resourceSlug, string $action, Request $request): Response
    {
        $this->denyAccessUnlessGranted($this->security['guard_role']);

        $resource = $this->getResource($resourceSlug);
        $bulkActions = $resource->configureBulkActions();

        if (!$bulkActions->has($action)) {
            throw $this->createNotFoundException(sprintf('Bulk action "%s" not found.', $action));
        }

        $bulkAction = $bulkActions->get($action);

        $requiredRole = $bulkAction->getRequiredRole();
        if ($requiredRole !== null) {
            $this->denyAccessUnlessGranted($requiredRole);
        }

        if ($bulkAction instanceof BulkDeleteAction) {
            $this->denyResourcePermission(AdminPermission::Delete, $resource);

            $actions = $resource->configureActions();
            if ($actions->has('delete')) {
                $deleteRequiredRole = $actions->get('delete')->getRequiredRole();
                if ($deleteRequiredRole !== null) {
                    $this->denyAccessUnlessGranted($deleteRequiredRole);
                }
            }
        }

        if ($bulkAction instanceof BulkForceDeleteAction) {
            if (!$resource->isSoftDeletable()) {
                throw $this->createNotFoundException('This resource does not support soft delete.');
            }
            $this->denyResourcePermission(AdminPermission::ForceDelete, $resource);
            $actions = $resource->configureActions();
            if ($actions->has('force_delete')) {
                $forceDeleteRequiredRole = $actions->get('force_delete')->getRequiredRole();
                if ($forceDeleteRequiredRole !== null) {
                    $this->denyAccessUnlessGranted($forceDeleteRequiredRole);
                }
            }
        }

        if (!$this->isCsrfTokenValid('bulk_' . $resourceSlug . '_' . $action, $request->request->getString('_token'))) {
            throw $this->createAccessDeniedException('Invalid CSRF token.');
        }

        $ids = array_filter($request->request->all('ids'));
        $records = array_values(array_filter(array_map(
            fn (string $id): ?object => $resource->findDataItem($id),
            $ids,
        )));
        $this->denyConditionalAction($bulkAction, $records);
        if ($bulkAction instanceof BulkDeleteAction) {
            $ids = array_values(array_filter($ids, function (string $id) use ($resource): bool {
                $record = $resource->findDataItem($id);

                return $record !== null && $this->isResourceGranted(AdminPermission::Delete, $resource, $record);
            }));
        }
        if ($bulkAction instanceof BulkForceDeleteAction) {
            // Mirrors forceDelete()'s refusal of a record that is not soft-deleted.
            $ids = array_values(array_filter($ids, function (string $id) use ($resource): bool {
                $record = $resource->findDataItem($id);

                return $record !== null && $resource->isEntityDeleted($record) && $this->isResourceGranted(AdminPermission::ForceDelete, $resource, $record);
            }));
        }
        try {
            $this->executeInTransaction(fn () => $bulkAction->execute($ids, $this->dataProvider, $resource));
        } catch (ActionInterruptedException $e) {
            $this->addFlash('error', $this->translateActionInterruption($e));

            return $this->redirectToRoute('admin_resource_list', ['resourceSlug' => $resourceSlug]);
        } catch (HttpExceptionInterface $e) {
            throw $e;
        } catch (\Throwable $e) {
            if (!$bulkAction instanceof LifecycleActionInterface) {
                throw $e;
            }

            $this->addFlash('error', $this->translator->trans('flash.bulk_action_error', [], 'LumineAdminBundle'));

            return $this->redirectToRoute('admin_resource_list', ['resourceSlug' => $resourceSlug]);
        }

        $this->addFlash('success', $this->translator->trans('flash.bulk_done', [], 'LumineAdminBundle'));

        return $this->redirectToRoute('admin_resource_list', ['resourceSlug' => $resourceSlug]);
    }

    public function delete(string $resourceSlug, int|string $id, Request $request): Response
    {
        $this->denyAccessUnlessGranted($this->security['guard_role']);

        $resource = $this->getResource($resourceSlug);
        $this->denyUnauthorizedAction($resource, 'delete');

        if (!$this->isCsrfTokenValid('delete.' . $resourceSlug . '.' . $id, $request->request->getString('_token'))) {
            throw $this->createAccessDeniedException('Invalid CSRF token.');
        }

        $entity = $this->findEntityOrThrow($resource, $id);
        $this->denyConditionalAction($resource->configureActions()->get('delete'), $entity);
        $this->denyResourcePermission(AdminPermission::Delete, $resource, $entity);

        $dispatchDelete = $this->shouldDispatch('delete');
        if ($dispatchDelete) {
            $beforeDelete = new BeforeDelete($entity, $resource);
            $this->eventDispatcher->dispatch($beforeDelete);
            if ($beforeDelete->isPropagationStopped()) {
                return $this->redirectToRoute('admin_resource_list', ['resourceSlug' => $resourceSlug]);
            }
        }

        if ($resource->isSoftDeletable()) {
            $resource->softDelete($entity);
            $this->dataProvider->flush();
            if ($dispatchDelete) {
                $this->eventDispatcher->dispatch(new AfterDelete($entity, $resource));
            }
            $this->addFlash('success', $this->translator->trans('flash.soft_deleted', [], 'LumineAdminBundle'));
        } else {
            $this->dataProvider->remove($entity);
            if ($dispatchDelete) {
                // Dispatch before flush so subscribers can still read the entity identifier
                $this->eventDispatcher->dispatch(new AfterDelete($entity, $resource));
            }
            $this->dataProvider->flush();
            $this->addFlash('success', $this->translator->trans('flash.deleted', [], 'LumineAdminBundle'));
        }

        return $this->redirectToRoute('admin_resource_list', ['resourceSlug' => $resourceSlug]);
    }

    public function restore(string $resourceSlug, int|string $id, Request $request): Response
    {
        $this->denyAccessUnlessGranted($this->security['guard_role']);

        $resource = $this->getResource($resourceSlug);

        if (!$resource->isSoftDeletable()) {
            throw $this->createNotFoundException('This resource does not support soft delete.');
        }

        $actions = $resource->configureActions();
        if (!$actions->has('delete')) {
            throw $this->createAccessDeniedException('Action "delete" is not configured for this resource.');
        }

        $requiredRole = $actions->get('delete')->getRequiredRole();
        if ($requiredRole !== null) {
            $this->denyAccessUnlessGranted($requiredRole);
        }

        if (!$this->isCsrfTokenValid('restore.' . $resourceSlug . '.' . $id, $request->request->getString('_token'))) {
            throw $this->createAccessDeniedException('Invalid CSRF token.');
        }

        $entity = $this->findEntityOrThrow($resource, $id);
        $this->denyConditionalAction($actions->get('delete'), $entity);
        $this->denyResourcePermission(AdminPermission::Restore, $resource, $entity);
        $resource->restore($entity);
        $this->dataProvider->flush();
        $this->addFlash('success', $this->translator->trans('flash.restored', [], 'LumineAdminBundle'));

        return $this->redirectToRoute('admin_resource_list', ['resourceSlug' => $resourceSlug]);
    }

    public function forceDelete(string $resourceSlug, int|string $id, Request $request): Response
    {
        $this->denyAccessUnlessGranted($this->security['guard_role']);

        $resource = $this->getResource($resourceSlug);
        if (!$resource->isSoftDeletable()) {
            throw $this->createNotFoundException('This resource does not support soft delete.');
        }

        $actions = $resource->configureActions();
        if (!$actions->has('force_delete')) {
            throw $this->createAccessDeniedException('Action "force_delete" is not configured for this resource.');
        }

        $requiredRole = $actions->get('force_delete')->getRequiredRole();
        if ($requiredRole !== null) {
            $this->denyAccessUnlessGranted($requiredRole);
        }

        $this->denyResourcePermission(AdminPermission::ForceDelete, $resource);

        if (!$this->isCsrfTokenValid('force_delete.' . $resourceSlug . '.' . $id, $request->request->getString('_token'))) {
            throw $this->createAccessDeniedException('Invalid CSRF token.');
        }

        $entity = $this->findEntityOrThrow($resource, $id);

        if (!$resource->isEntityDeleted($entity)) {
            throw $this->createNotFoundException('This entity is not soft-deleted and cannot be force-deleted.');
        }

        $this->denyConditionalAction($actions->get('force_delete'), $entity);
        $this->denyResourcePermission(AdminPermission::ForceDelete, $resource, $entity);

        $this->dataProvider->remove($entity);
        $this->dataProvider->flush();

        $this->addFlash('success', $this->translator->trans('flash.force_deleted', [], 'LumineAdminBundle'));

        return $this->redirectToRoute('admin_resource_list', ['resourceSlug' => $resourceSlug]);
    }

    public function replicate(string $resourceSlug, int|string $id, Request $request): Response
    {
        $this->denyAccessUnlessGranted($this->security['guard_role']);

        $resource = $this->getResource($resourceSlug);

        $actions = $resource->configureActions();
        if (!$actions->has('replicate')) {
            throw $this->createAccessDeniedException('Action "replicate" is not configured for this resource.');
        }

        $requiredRole = $actions->get('replicate')->getRequiredRole();
        if ($requiredRole !== null) {
            $this->denyAccessUnlessGranted($requiredRole);
        }

        if (!$this->isCsrfTokenValid('replicate.' . $resourceSlug . '.' . $id, $request->request->getString('_token'))) {
            throw $this->createAccessDeniedException('Invalid CSRF token.');
        }

        $entity = $this->findEntityOrThrow($resource, $id);
        $this->denyConditionalAction($actions->get('replicate'), $entity);
        $this->denyResourcePermission(AdminPermission::Replicate, $resource, $entity);
        $this->denyUnauthorizedAction($resource, 'create');

        // BKL-264: replicate relies on Doctrine metadata to reset identifiers/relations.
        if ($this->em === null) {
            throw new HttpException(Response::HTTP_NOT_IMPLEMENTED, 'Replicate requires doctrine/orm.');
        }

        $meta = $this->em->getClassMetadata($entity::class);
        $allowedRelations = $resource->configureReplicateFields();
        $clone = $this->createReplicateCopy($entity, $meta, $allowedRelations);

        // Build the copies/links so a BeforeReplicate listener sees a complete
        // clone. What actually gets persisted/linked is rebuilt from the
        // clone's fields AFTER the stop check below, so a listener that
        // changes a listed association (e.g. clears a collection) is honored.
        foreach ($allowedRelations as $fieldName) {
            if (!$meta->isAssociationInverseSide($fieldName)) {
                // A listed owning OneToOne (BKL-373): the related record is
                // copied one level deep, same as a listed inverse association.
                // Gated on isUniqueOwningOneToOne(): under STI the join column
                // carries no unique index, so it is left as an ordinary owning
                // field, kept by reference (see that helper's docblock).
                if ($this->isUniqueOwningOneToOne($meta, $fieldName)) {
                    $current = $meta->getFieldValue($clone, $fieldName);
                    if ($current !== null) {
                        $this->em->initializeObject($current);
                        $targetMeta = $this->em->getClassMetadata($meta->getAssociationTargetClass($fieldName));
                        $copy = $this->createReplicateCopy($current, $targetMeta, []);
                        $meta->setFieldValue($clone, $fieldName, $copy);
                    }
                }

                continue;
            }

            [$mappedBy, $targetMeta] = $this->resolveReplicateMappedBy($meta, $fieldName);

            if ($targetMeta->isCollectionValuedAssociation($mappedBy)) {
                // Inverse ManyToMany: SHARE the same related records.
                $current = $meta->getFieldValue($clone, $fieldName);
                $relatedRecords = $current instanceof \Doctrine\Common\Collections\Collection ? $current->toArray() : [];
                $meta->setFieldValue($clone, $fieldName, new \Doctrine\Common\Collections\ArrayCollection($relatedRecords));

                continue;
            }

            // OneToMany, or the inverse side of OneToOne: COPY each related record.
            $current = $meta->getFieldValue($clone, $fieldName);
            if ($meta->isCollectionValuedAssociation($fieldName)) {
                $originals = $current instanceof \Doctrine\Common\Collections\Collection ? $current->toArray() : [];
                $copies = [];
                foreach ($originals as $original) {
                    $this->em->initializeObject($original);
                    $copy = $this->createReplicateCopy($original, $targetMeta, [], $mappedBy);
                    $targetMeta->setFieldValue($copy, $mappedBy, $clone);
                    $copies[] = $copy;
                }
                $meta->setFieldValue($clone, $fieldName, new \Doctrine\Common\Collections\ArrayCollection($copies));
            } elseif ($current !== null) {
                $this->em->initializeObject($current);
                $copy = $this->createReplicateCopy($current, $targetMeta, [], $mappedBy);
                $targetMeta->setFieldValue($copy, $mappedBy, $clone);
                $meta->setFieldValue($clone, $fieldName, $copy);
            }
        }

        $dispatchReplicate = $this->shouldDispatch('replicate');
        if ($dispatchReplicate) {
            $beforeReplicate = new BeforeReplicate($entity, $clone, $resource);
            $this->eventDispatcher->dispatch($beforeReplicate);
            if ($beforeReplicate->isPropagationStopped()) {
                return $this->redirectToRoute('admin_resource_edit', ['resourceSlug' => $resourceSlug, 'id' => $id]);
            }
        }

        // Read each listed association's CURRENT value on the clone — a
        // BeforeReplicate listener may have replaced it — and only now mutate
        // managed records (M2M owning-collection add()) and persist copies.
        foreach ($allowedRelations as $fieldName) {
            if (!$meta->isAssociationInverseSide($fieldName)) {
                // A listed owning OneToOne (BKL-373): persist the copy built
                // above, reading the clone's CURRENT value (a BeforeReplicate
                // listener may have replaced it).
                if ($this->isUniqueOwningOneToOne($meta, $fieldName)) {
                    $current = $meta->getFieldValue($clone, $fieldName);
                    if ($current !== null) {
                        $this->dataProvider->persist($current);
                    }
                }

                continue;
            }

            [$mappedBy, $targetMeta] = $this->resolveReplicateMappedBy($meta, $fieldName);
            $current = $meta->getFieldValue($clone, $fieldName);

            if ($targetMeta->isCollectionValuedAssociation($mappedBy)) {
                // Link-kind: add the clone to each related record's owning collection.
                $relatedRecords = $current instanceof \Doctrine\Common\Collections\Collection ? $current->toArray() : [];
                foreach ($relatedRecords as $relatedRecord) {
                    $owningCollection = $targetMeta->getFieldValue($relatedRecord, $mappedBy);
                    if ($owningCollection instanceof \Doctrine\Common\Collections\Collection && !$owningCollection->contains($clone)) {
                        $owningCollection->add($clone);
                    }
                }

                continue;
            }

            // Copy-kind: persist each element present now, back-reference pointing at the clone.
            if ($meta->isCollectionValuedAssociation($fieldName)) {
                $elements = $current instanceof \Doctrine\Common\Collections\Collection ? $current->toArray() : [];
                foreach ($elements as $element) {
                    $targetMeta->setFieldValue($element, $mappedBy, $clone);
                    $this->dataProvider->persist($element);
                }
            } elseif ($current !== null) {
                $targetMeta->setFieldValue($current, $mappedBy, $clone);
                $this->dataProvider->persist($current);
            }
        }

        $this->dataProvider->persist($clone);
        $this->dataProvider->flush();

        if ($dispatchReplicate) {
            $this->eventDispatcher->dispatch(new AfterReplicate($entity, $clone, $resource));
        }

        $this->addFlash('success', $this->translator->trans(
            'flash.replicated',
            ['%label%' => $this->translator->trans($resource->getLabel())],
            'LumineAdminBundle'
        ));

        $cloneId = $resource->getEntityIdentifier($clone);

        return $this->redirectToRoute('admin_resource_edit', ['resourceSlug' => $resourceSlug, 'id' => $cloneId]);
    }

    /**
     * Shallow-copies $original for replication: a PHP `clone`, every identifier
     * field reset to null, every inverse-side association NOT in $keptFields
     * reset (an empty collection, or null for a single-valued association such
     * as an inverse OneToOne), and every owning OneToOne NOT in $keptFields and
     * not $backReferenceField reset or refused (BKL-373) — but only when
     * isUniqueOwningOneToOne() confirms its join column is actually unique per
     * the mapping; otherwise it is left untouched, kept by reference like any
     * other owning association (e.g. under single-table inheritance, where
     * Doctrine does not mark the join column unique). When it is unique: null
     * if its current value is null, null if its join column is nullable, or a
     * \LogicException if the join column is NOT NULL and holds a value —
     * replicating would otherwise violate that column's unique index on flush.
     * $backReferenceField is the $mappedBy field a DEC-039 child copy gets
     * re-pointed to right after this call and must therefore be left untouched
     * here. An owning ManyToMany gets its own new ArrayCollection holding the
     * SAME related records, whatever $keptFields holds (BKL-379): PHP's `clone`
     * would otherwise share the container with the original. A ManyToOne is
     * kept by reference, and any listed association is left as PHP's `clone`
     * produced it — the caller decides what happens to a listed one (see
     * DEC-039, BKL-363, and BKL-373 for owning OneToOne).
     *
     * @param list<string> $keptFields
     */
    private function createReplicateCopy(object $original, \Doctrine\ORM\Mapping\ClassMetadata $meta, array $keptFields, ?string $backReferenceField = null): object
    {
        $copy = clone $original;

        foreach ($meta->getIdentifierFieldNames() as $idField) {
            $meta->setFieldValue($copy, $idField, null);
        }

        foreach ($meta->getAssociationNames() as $fieldName) {
            if ($meta->isAssociationInverseSide($fieldName)) {
                if (in_array($fieldName, $keptFields, true)) {
                    continue;
                }

                if ($meta->isCollectionValuedAssociation($fieldName)) {
                    $meta->setFieldValue($copy, $fieldName, new \Doctrine\Common\Collections\ArrayCollection());
                } else {
                    $meta->setFieldValue($copy, $fieldName, null);
                }

                continue;
            }

            // Owning + collection-valued is a ManyToMany: PHP's shallow clone
            // shares the container with the original, so give the copy its own
            // holding the same related records (BKL-379).
            if ($meta->isCollectionValuedAssociation($fieldName)) {
                $current = $meta->getFieldValue($copy, $fieldName);
                if ($current instanceof \Doctrine\Common\Collections\Collection) {
                    $meta->setFieldValue($copy, $fieldName, new \Doctrine\Common\Collections\ArrayCollection($current->toArray()));
                }

                continue;
            }

            if (in_array($fieldName, $keptFields, true) || $fieldName === $backReferenceField || $meta->isIdentifier($fieldName)) {
                continue;
            }

            if (!$this->isUniqueOwningOneToOne($meta, $fieldName)) {
                continue;
            }

            $current = $meta->getFieldValue($copy, $fieldName);
            if ($current === null) {
                continue;
            }

            if ($this->isNullableJoinColumn($meta, $fieldName)) {
                $meta->setFieldValue($copy, $fieldName, null);

                continue;
            }

            throw new \LogicException(sprintf(
                'Cannot replicate %s: its owning OneToOne association "%s" has a non-nullable join column, so the copy can neither share the related %s (its join column is unique) nor leave it empty. List "%s" in the resource\'s configureReplicateFields() to duplicate the related record; this is only possible on the replicated record itself, not on a record copied as its child.',
                $meta->getName(),
                $fieldName,
                $meta->getAssociationTargetClass($fieldName),
                $fieldName,
            ));
        }

        return $copy;
    }

    /**
     * True if $fieldName is the owning side of a OneToOne on $meta whose join
     * column is actually unique according to the mapping — the null/copy/
     * refuse rule (BKL-373) applies only then; an owning OneToOne WITHOUT a
     * unique join column is left untouched, kept by reference like any other
     * owning association. This is a mapping fact to read, never an
     * assumption: an owning OneToOne does not always carry a unique index.
     *
     * A single join column is unique when its own `unique` flag is true —
     * either set explicitly (`#[JoinColumn(unique: true)]`) or by Doctrine
     * itself, which it does for a OneToOne's single, non-identifier join
     * column UNLESS the declaring class is single-table-inheritance ("STI"):
     * ORM 3's ToOneOwningSideMapping::__construct() and ORM 2.17's
     * ClassMetadataInfo::_validateAndCompleteOneToOneMapping() both guard
     * that assignment with `! $isInheritanceTypeSingleTable`. A composite
     * join (several join columns) is never given a per-column `unique` flag;
     * both ORM versions instead add a table-level constraint named
     * `<fieldName>_uniq` to `$meta->table['uniqueConstraints']` (same array
     * shape, same key, on both versions), so that key's presence is what
     * marks a composite join as unique here.
     */
    private function isUniqueOwningOneToOne(\Doctrine\ORM\Mapping\ClassMetadata $meta, string $fieldName): bool
    {
        if (!$this->isOwningOneToOne($meta, $fieldName)) {
            return false;
        }

        $assoc = $meta->getAssociationMapping($fieldName);
        $joinColumns = is_array($assoc) ? ($assoc['joinColumns'] ?? []) : $assoc->joinColumns;

        if (count($joinColumns) > 1) {
            return isset($meta->table['uniqueConstraints'][$fieldName . '_uniq']);
        }

        foreach ($joinColumns as $joinColumn) {
            $unique = is_array($joinColumn) ? ($joinColumn['unique'] ?? false) : ($joinColumn->unique ?? false);
            if ($unique === true) {
                return true;
            }
        }

        return false;
    }

    /**
     * True if $fieldName is the owning side of a OneToOne on $meta. Portable
     * across ORM 2.17 (array mapping) and ORM 3 (mapping object, where
     * ArrayAccess triggers a deprecation) — see getAssociationOption().
     */
    private function isOwningOneToOne(\Doctrine\ORM\Mapping\ClassMetadata $meta, string $fieldName): bool
    {
        if ($meta->isAssociationInverseSide($fieldName) || !$meta->isSingleValuedAssociation($fieldName)) {
            return false;
        }

        $assoc = $meta->getAssociationMapping($fieldName);

        return is_array($assoc)
            ? ($assoc['type'] ?? null) === \Doctrine\ORM\Mapping\ClassMetadata::ONE_TO_ONE
            : $assoc->isOneToOne();
    }

    /**
     * True if every join column of the owning association $fieldName on $meta
     * is nullable. A join column is nullable unless its mapping explicitly
     * says nullable: false (Doctrine's own default for a JoinColumn).
     */
    private function isNullableJoinColumn(\Doctrine\ORM\Mapping\ClassMetadata $meta, string $fieldName): bool
    {
        $assoc = $meta->getAssociationMapping($fieldName);
        $joinColumns = is_array($assoc) ? ($assoc['joinColumns'] ?? []) : $assoc->joinColumns;

        foreach ($joinColumns as $joinColumn) {
            $nullable = is_array($joinColumn) ? ($joinColumn['nullable'] ?? true) : ($joinColumn->nullable ?? true);
            if ($nullable === false) {
                return false;
            }
        }

        return true;
    }

    /**
     * Resolves a listed inverse association's owning field name and the
     * ClassMetadata of the target entity that declares it, used to decide
     * between the SHARE and COPY rules of DEC-039.
     *
     * @return array{0: string, 1: \Doctrine\ORM\Mapping\ClassMetadata}
     */
    private function resolveReplicateMappedBy(\Doctrine\ORM\Mapping\ClassMetadata $meta, string $fieldName): array
    {
        $mappedBy = $meta->getAssociationMappedByTargetField($fieldName);
        $targetMeta = $this->em->getClassMetadata($meta->getAssociationTargetClass($fieldName));

        return [$mappedBy, $targetMeta];
    }

    public function relationList(string $resourceSlug, int|string $id, string $relationship, Request $request): Response
    {
        $this->denyAccessUnlessGranted($this->security['guard_role']);

        $resource = $this->getResource($resourceSlug);
        $parent = $this->findEntityOrThrow($resource, $id);
        $rm = $this->resolveRelationManager($resource, $relationship);

        if (!$rm->hasDedicatedPage()) {
            throw $this->createNotFoundException();
        }

        $this->getRelationAssociationMapping($resource, $rm);
        $this->denyResourcePermission(AdminPermission::View, $resource, $parent);

        $rows = $this->getRelatedEntities($parent, $rm->getRelationship());
        $page = max(1, $request->query->getInt('page', 1));
        $perPage = 20;
        $allRows = is_array($rows) ? $rows : iterator_to_array($rows);
        $total = count($allRows);
        $pageCount = max(1, (int) ceil($total / $perPage));
        $pagedRows = array_slice($allRows, ($page - 1) * $perPage, $perPage);

        $actions = $rm->configureActions();

        return $this->render('@LumineAdmin/relation/list.html.twig', [
            'resource' => $resource,
            'resources' => $this->registry->all(),
            'navigationGroups' => $this->resolveNavigation(),
            'parent' => $parent,
            'entityId' => $id,
            'relationManager' => $rm,
            'relationship' => $relationship,
            'label' => $rm->getLabel(),
            'fields' => $rm->configureFields()->getListFields($this->sfSecurity),
            'actions' => $actions,
            'actionStates' => $this->buildRelationActionStates($rm, $resource, $parent, $pagedRows),
            'rows' => $pagedRows,
            'page' => $page,
            'pageCount' => $pageCount,
            'total' => $total,
        ]);
    }

    public function relationNew(string $resourceSlug, int|string $id, string $relationship, Request $request): Response
    {
        $this->denyAccessUnlessGranted($this->security['guard_role']);

        $resource = $this->getResource($resourceSlug);
        $parent = $this->findEntityOrThrow($resource, $id);
        $rm = $this->resolveRelationManager($resource, $relationship);
        $this->denyUnauthorizedRelationAction($rm, 'create', $resource, $parent);

        // BKL-264: relation managers resolve related entities through Doctrine
        // (explicit guard here mirrors relationEdit()/relationDelete() so safety
        // does not rely on getRelationAssociationMapping() call ordering).
        if ($this->em === null) {
            throw new HttpException(Response::HTTP_NOT_IMPLEMENTED, 'Relation managers require doctrine/orm.');
        }

        $assoc = $this->getRelationAssociationMapping($resource, $rm);

        $relatedClass = $rm->getRelatedEntityClass(new DoctrineResourceMetadata($this->em->getClassMetadata($parent::class)));
        $child = new $relatedClass();

        $mappedBy = $this->getAssociationOption($assoc, 'mappedBy');
        if ($mappedBy !== null) {
            $rmFields = $rm->configureFields();
            if ($rmFields->has($mappedBy)) {
                throw new \LogicException(sprintf(
                    'RelationManager "%s" must not expose the mapped-by field "%s" in configureFields().',
                    $rm::class,
                    $mappedBy
                ));
            }
            $this->accessor->setValue($child, $mappedBy, $parent);
        } else {
            $rmFields = $rm->configureFields();
        }

        $rm->initializeNewEntity($child, $parent, $this->getUser());

        $form = $this->buildEntityForm($rmFields, $child);
        $form->handleRequest($request);

        $returnPage = $request->query->getString('returnPage', 'show');

        if ($form->isSubmitted() && $form->isValid()) {
            $parentCollection = $this->accessor->getValue($parent, $relationship);
            if ($parentCollection instanceof \Doctrine\Common\Collections\Collection) {
                $parentCollection->add($child);
            }
            $this->dataProvider->persist($child);
            $this->dataProvider->flush();
            $this->addFlash('success', $this->translator->trans('flash.relation_created', [], 'LumineAdminBundle'));

            if ($returnPage === 'edit') {
                return $this->redirectToRoute('admin_resource_edit', ['resourceSlug' => $resourceSlug, 'id' => $id, '_fragment' => 'relation-' . $relationship]);
            }

            return $this->redirectToRoute('admin_resource_show', ['resourceSlug' => $resourceSlug, 'id' => $id, '_fragment' => 'relation-' . $relationship]);
        }

        return $this->render('@LumineAdmin/relation/form.html.twig', [
            'resource'        => $resource,
            'resources'       => $this->registry->all(),
            'navigationGroups' => $this->resolveNavigation(),
            'parent'          => $parent,
            'relationManager' => $rm,
            'relationship'    => $relationship,
            'form'            => $form,
            'fieldSections'   => $this->buildFormSections($rmFields),
            'mode'            => 'new',
            'returnPage'      => $returnPage,
        ]);
    }

    public function relationEdit(string $resourceSlug, int|string $id, string $relationship, int|string $relId, Request $request): Response
    {
        $this->denyAccessUnlessGranted($this->security['guard_role']);

        $resource = $this->getResource($resourceSlug);
        $parent = $this->findEntityOrThrow($resource, $id);
        $rm = $this->resolveRelationManager($resource, $relationship);
        $this->denyUnauthorizedRelationAction($rm, 'edit', $resource, $parent);

        // BKL-264: relation managers resolve related entities through Doctrine.
        if ($this->em === null) {
            throw new HttpException(Response::HTTP_NOT_IMPLEMENTED, 'Relation managers require doctrine/orm.');
        }

        $relatedClass = $rm->getRelatedEntityClass(new DoctrineResourceMetadata($this->em->getClassMetadata($parent::class)));
        $child = $this->em->getRepository($relatedClass)->find($relId)
            ?? throw $this->createNotFoundException();

        $this->assertChildBelongsToParent($resource, $rm, $child, $parent);
        $this->denyConditionalAction($rm->configureActions()->get('edit'), $child);

        $rmFields = $rm->configureFields();
        $form = $this->buildEntityForm($rmFields, $child);
        $form->handleRequest($request);

        $returnPage = $request->query->getString('returnPage', 'show');

        if ($form->isSubmitted() && $form->isValid()) {
            $this->dataProvider->flush();
            $this->addFlash('success', $this->translator->trans('flash.relation_updated', [], 'LumineAdminBundle'));

            if ($returnPage === 'edit') {
                return $this->redirectToRoute('admin_resource_edit', ['resourceSlug' => $resourceSlug, 'id' => $id, '_fragment' => 'relation-' . $relationship]);
            }

            return $this->redirectToRoute('admin_resource_show', ['resourceSlug' => $resourceSlug, 'id' => $id, '_fragment' => 'relation-' . $relationship]);
        }

        return $this->render('@LumineAdmin/relation/form.html.twig', [
            'resource'        => $resource,
            'resources'       => $this->registry->all(),
            'navigationGroups' => $this->resolveNavigation(),
            'parent'          => $parent,
            'relationManager' => $rm,
            'relationship'    => $relationship,
            'form'            => $form,
            'fieldSections'   => $this->buildFormSections($rmFields),
            'mode'            => 'edit',
            'child'           => $child,
            'relId'           => $relId,
            'returnPage'      => $returnPage,
        ]);
    }

    public function relationDelete(string $resourceSlug, int|string $id, string $relationship, int|string $relId, Request $request): Response
    {
        $this->denyAccessUnlessGranted($this->security['guard_role']);

        $resource = $this->getResource($resourceSlug);
        $parent = $this->findEntityOrThrow($resource, $id);
        $rm = $this->resolveRelationManager($resource, $relationship);
        $this->denyUnauthorizedRelationAction($rm, 'delete', $resource, $parent);

        // BKL-264: relation managers resolve related entities through Doctrine.
        if ($this->em === null) {
            throw new HttpException(Response::HTTP_NOT_IMPLEMENTED, 'Relation managers require doctrine/orm.');
        }

        $relatedClass = $rm->getRelatedEntityClass(new DoctrineResourceMetadata($this->em->getClassMetadata($parent::class)));
        $child = $this->em->getRepository($relatedClass)->find($relId)
            ?? throw $this->createNotFoundException();

        $this->assertChildBelongsToParent($resource, $rm, $child, $parent);
        $this->denyConditionalAction($rm->configureActions()->get('delete'), $child);

        if (!$this->isCsrfTokenValid('relation_delete.' . $resourceSlug . '.' . $relationship . '.' . $relId, $request->request->getString('_token'))) {
            throw $this->createAccessDeniedException('Invalid CSRF token.');
        }

        $childResource = $this->registry->findByEntityClass($this->em->getClassMetadata($child::class)->getName());
        if ($childResource !== null && $childResource->isSoftDeletable()) {
            $childResource->softDelete($child);
        } else {
            $this->dataProvider->remove($child);
        }
        $this->dataProvider->flush();
        $this->addFlash('success', $this->translator->trans('flash.relation_deleted', [], 'LumineAdminBundle'));

        $returnPage = $request->query->getString('returnPage', 'show');
        if ($returnPage === 'edit') {
            return $this->redirectToRoute('admin_resource_edit', ['resourceSlug' => $resourceSlug, 'id' => $id]);
        }

        return $this->redirectToRoute('admin_resource_show', ['resourceSlug' => $resourceSlug, 'id' => $id]);
    }

    /**
     * Returns the IDs of the previous and next records in the filtered/sorted list.
     *
     * @return array{prev: int|string|null, next: int|string|null}
     */
    private function findAdjacentRecords(AbstractResource $resource, object $entity, ResourceListUrlState $listState): array
    {
        // BKL-264: adjacent-record navigation walks a Doctrine query; disabled without doctrine/orm.
        // BKL-275: also disabled for a transient resource (buildFilteredQueryBuilder()
        // would call $em->getClassMetadata() on a non-Doctrine-mapped class and throw).
        if ($this->em === null || $this->em->getMetadataFactory()->isTransient($resource->getEntityClass())) {
            return ['prev' => null, 'next' => null];
        }

        $currentId = $resource->getEntityIdentifier($entity);
        $fields = $resource->configureFields();

        $qb = $resource->buildFilteredQueryBuilder($this->em, $fields, $listState->toCriteria());

        // Non-Doctrine resources return an empty QB (no root entities) — no adjacent navigation.
        if ([] === $qb->getRootAliases()) {
            return ['prev' => null, 'next' => null];
        }

        $alias = $qb->getRootAliases()[0];

        try {
            $idField = $this->em->getClassMetadata($resource->getEntityClass())->getSingleIdentifierFieldName();
        } catch (\Throwable) {
            return ['prev' => null, 'next' => null];
        }

        $ids = $qb
            ->select($alias . '.' . $idField)
            ->setMaxResults(1000)
            ->getQuery()
            ->getSingleColumnResult();

        $pos = array_search((string) $currentId, array_map('strval', $ids), true);

        if ($pos === false) {
            return ['prev' => null, 'next' => null];
        }

        return [
            'prev' => $pos > 0 ? $ids[$pos - 1] : null,
            'next' => $pos < \count($ids) - 1 ? $ids[$pos + 1] : null,
        ];
    }

    private function getResource(string $slug): AbstractResource
    {
        if (!$this->registry->has($slug)) {
            throw $this->createNotFoundException(sprintf('Resource "%s" not found.', $slug));
        }

        return $this->registry->getBySlug($slug);
    }

    private function findEntityOrThrow(AbstractResource $resource, int|string $id): object
    {
        return $resource->findDataItem($id)
            ?? throw $this->createNotFoundException();
    }

    private function denyUnauthorizedAction(AbstractResource $resource, string $actionName): void
    {
        $actions = $resource->configureActions();

        if (!$actions->has($actionName)) {
            throw $this->createAccessDeniedException(sprintf('Action "%s" is not configured for this resource.', $actionName));
        }

        $permission = match($actionName) {
            'create'        => AdminPermission::Create,
            'edit'          => AdminPermission::Edit,
            'delete'        => AdminPermission::Delete,
            'show'          => AdminPermission::View,
            'force_delete'  => AdminPermission::ForceDelete,
            default         => throw new \LogicException(sprintf('No AdminPermission mapped for action "%s". Update denyUnauthorizedAction() when adding new action types.', $actionName)),
        };
        $this->denyResourcePermission($permission, $resource);

        $requiredRole = $actions->get($actionName)->getRequiredRole();
        if ($requiredRole !== null) {
            $this->denyAccessUnlessGranted($requiredRole);
        }

        if ('create' === $actionName) {
            $this->denyConditionalAction($actions->get($actionName));
        }
    }

    private function denyConditionalAction(object $action, mixed $subject = null): void
    {
        if (!$this->isConditionalActionAvailable($action, $subject)) {
            throw $this->createAccessDeniedException(sprintf('Action "%s" is not available in the current state.', $action->getName()));
        }
    }

    private function isConditionalActionAvailable(object $action, mixed $subject = null): bool
    {
        return !$action instanceof ConditionalActionInterface
            || ($action->isVisible($subject) && !$action->isDisabled($subject));
    }

    private function denyUnauthorizedRelationAction(
        AbstractRelationManager $rm,
        string $actionName,
        AbstractResource $resource,
        object $parent,
    ): void {
        $this->denyResourcePermission(AdminPermission::Edit, $resource, $parent);

        $actions = $rm->configureActions();

        if (!$actions->has($actionName)) {
            throw $this->createAccessDeniedException(
                sprintf('Action "%s" is not configured for this relation manager.', $actionName)
            );
        }

        $requiredRole = $actions->get($actionName)->getRequiredRole();
        if ($requiredRole !== null) {
            $this->denyAccessUnlessGranted($requiredRole);
        }

        if ('create' === $actionName) {
            $this->denyConditionalAction($actions->get($actionName));
        }
    }

    /**
     * Mirrors denyUnauthorizedRelationAction() and denyConditionalAction() (CSRF aside) so a relation
     * manager control is rendered only when the request it triggers would pass.
     *
     * @param iterable<array-key, object> $rows the exact rows rendered by the template
     *
     * @return array{create: array{visible: bool, disabled: bool}, rows: array<array-key, array{edit: bool, delete: bool}>}
     */
    private function buildRelationActionStates(AbstractRelationManager $rm, AbstractResource $resource, object $parent, iterable $rows): array
    {
        $actions = $rm->configureActions();
        $parentEditable = $this->isResourceGranted(AdminPermission::Edit, $resource, $parent);
        $granted = function (string $name) use ($actions, $parentEditable): bool {
            if (!$parentEditable || !$actions->has($name)) {
                return false;
            }

            $requiredRole = $actions->get($name)->getRequiredRole();

            return null === $requiredRole || $this->isGranted($requiredRole);
        };

        $createVisible = false;
        $createDisabled = false;
        if ($granted('create')) {
            $create = $actions->get('create');
            $createVisible = !$create instanceof ConditionalActionInterface || $create->isVisible(null);
            $createDisabled = $createVisible && $create instanceof ConditionalActionInterface && $create->isDisabled(null);
        }

        $editGranted = $granted('edit');
        $deleteGranted = $granted('delete');
        $rowStates = [];
        foreach ($rows as $key => $row) {
            $rowStates[$key] = [
                'edit' => $editGranted && $this->isConditionalActionAvailable($actions->get('edit'), $row),
                'delete' => $deleteGranted && $this->isConditionalActionAvailable($actions->get('delete'), $row),
            ];
        }

        return ['create' => ['visible' => $createVisible, 'disabled' => $createDisabled], 'rows' => $rowStates];
    }

    private function resolveRelationManager(AbstractResource $resource, string $relationship): AbstractRelationManager
    {
        foreach ($resource->configureRelationManagers() as $rmClass) {
            $rm = new $rmClass();
            if ($rm->getRelationship() === $relationship) {
                return $rm;
            }
        }

        throw $this->createNotFoundException(sprintf('Relation manager "%s" not found.', $relationship));
    }

    private function assertChildBelongsToParent(AbstractResource $resource, AbstractRelationManager $rm, object $child, object $parent): void
    {
        $assoc = $this->getRelationAssociationMapping($resource, $rm);

        $mappedBy = $this->getAssociationOption($assoc, 'mappedBy');
        if ($mappedBy !== null && !$this->associationValueContainsParent($this->accessor->getValue($child, $mappedBy), $parent)) {
            throw $this->createNotFoundException();
        }

        $inversedBy = $this->getAssociationOption($assoc, 'inversedBy');
        if ($inversedBy !== null && !$this->associationValueContainsParent($this->accessor->getValue($child, $inversedBy), $parent)) {
            throw $this->createNotFoundException();
        }
    }

    private function getRelationAssociationMapping(AbstractResource $resource, AbstractRelationManager $rm): mixed
    {
        // BKL-264: relation managers require Doctrine metadata.
        if ($this->em === null) {
            throw new HttpException(Response::HTTP_NOT_IMPLEMENTED, 'Relation managers require doctrine/orm.');
        }

        $relationship = $rm->getRelationship();
        $metadata = $this->em->getClassMetadata($resource->getEntityClass());

        if (!$metadata->hasAssociation($relationship)) {
            throw new \LogicException(sprintf(
                'RelationManager "%s" references unknown association "%s" on "%s".',
                $rm::class,
                $relationship,
                $resource->getEntityClass(),
            ));
        }

        return $metadata->getAssociationMapping($relationship);
    }

    private function getAssociationOption(mixed $associationMapping, string $option): mixed
    {
        if (is_array($associationMapping)) {
            return $associationMapping[$option] ?? null;
        }

        return $associationMapping->{$option} ?? null;
    }

    private function associationValueContainsParent(mixed $value, object $parent): bool
    {
        if ($value instanceof \Doctrine\Common\Collections\Collection) {
            return $value->contains($parent);
        }

        if (is_iterable($value)) {
            foreach ($value as $item) {
                if ($item === $parent) {
                    return true;
                }
            }

            return false;
        }

        return $value === $parent;
    }

    private function eagerLoadRelationships(object $entity, array $relationships): void
    {
        // BKL-264: eager loading is a Doctrine optimisation; nothing to do without it.
        if ([] === $relationships || $this->em === null) {
            return;
        }

        $class = $this->em->getClassMetadata($entity::class)->getName();
        $qb = $this->em->createQueryBuilder()
            ->select('e')
            ->from($class, 'e')
            ->where('e = :entity')
            ->setParameter('entity', $entity);

        foreach ($relationships as $relationship) {
            $qb->addSelect($relationship)
               ->leftJoin('e.'.$relationship, $relationship);
        }

        $qb->getQuery()->getResult();
    }

    private function getRelatedEntities(object $parentEntity, string $relationship): iterable
    {
        $value = $this->accessor->getValue($parentEntity, $relationship);
        if ($value instanceof \Doctrine\Common\Collections\Collection) {
            $items = $value->toArray();
        } elseif (is_iterable($value)) {
            $items = is_array($value) ? $value : iterator_to_array($value);
        } else {
            $items = [];
        }

        if ($items === []) {
            return $items;
        }

        $realClass = $this->em->getClassMetadata($items[array_key_first($items)]::class)->getName();
        $childResource = $this->registry->findByEntityClass($realClass);
        if ($childResource === null || !$childResource->isSoftDeletable()) {
            return $items;
        }

        return array_values(array_filter(
            $items,
            fn (object $item): bool => !$childResource->isEntityDeleted($item),
        ));
    }

    private function resolveNavigation(): array
    {
        return $this->navigationResolver->resolve();
    }

    private function isResourceGranted(AdminPermission $permission, AbstractResource $resource, ?object $record = null): bool
    {
        return $this->sfSecurity->isGranted(
            $permission->value,
            new AdminAuthorizationSubject($resource, $record),
        );
    }

    private function isCreateActionGranted(AbstractResource $resource): bool
    {
        $actions = $resource->configureActions();

        return $actions->has('create')
            && $this->isResourceGranted(AdminPermission::Create, $resource)
            && (null === $actions->get('create')->getRequiredRole() || $this->isGranted($actions->get('create')->getRequiredRole()))
            && $this->isConditionalActionAvailable($actions->get('create'));
    }

    private function denyResourcePermission(AdminPermission $permission, AbstractResource $resource, ?object $record = null): void
    {
        if (!$this->isResourceGranted($permission, $resource, $record)) {
            throw $this->createAccessDeniedException(sprintf(
                'Access denied for admin permission "%s" on resource "%s".',
                $permission->value,
                $resource->getSlug(),
            ));
        }
    }

    private function buildFormSections(FieldCollection $collection): array
    {
        return $this->formSectionBuilder->buildFormSections($collection);
    }

    private function buildDetailSections(FieldCollection $collection): array
    {
        return $this->formSectionBuilder->buildDetailSections($collection);
    }


    public function modalCrudForm(string $resourceSlug, string $action, Request $request, int|string|null $id = null): Response
    {
        $this->denyAccessUnlessGranted($this->security['guard_role']);

        $resource = $this->getResource($resourceSlug);

        if ($action === 'create') {
            $this->denyUnauthorizedAction($resource, 'create');
            $entity = $resource->instantiateEntity();
        } elseif ($action === 'edit') {
            $this->denyUnauthorizedAction($resource, 'edit');
            $entity = $this->findEntityOrThrow($resource, $id);
            $this->denyConditionalAction($resource->configureActions()->get('edit'), $entity);
            $this->denyResourcePermission(AdminPermission::Edit, $resource, $entity);
        } else {
            throw $this->createNotFoundException(sprintf('Unknown inline modal action "%s".', $action));
        }

        $fieldCollection = $resource->configureFields();
        $form = $this->buildEntityForm($fieldCollection, $entity, $resource, 'modal_' . $action);

        return $this->render('@LumineAdmin/resource/modal_crud_form.html.twig', [
            'form' => $form,
            'resource' => $resource,
            'resourceSlug' => $resourceSlug,
            'action' => $action,
            'id' => $id,
            'fieldSections' => $this->buildFormSections($fieldCollection),
        ]);
    }

    public function modalCrudSubmit(string $resourceSlug, string $action, Request $request, int|string|null $id = null): Response
    {
        $this->denyAccessUnlessGranted($this->security['guard_role']);

        $resource = $this->getResource($resourceSlug);

        if ($action === 'create') {
            $this->denyUnauthorizedAction($resource, 'create');
            $entity = $resource->instantiateEntity();
            $oldUploadFilenames = [];
        } elseif ($action === 'edit') {
            $this->denyUnauthorizedAction($resource, 'edit');
            $entity = $this->findEntityOrThrow($resource, $id);
            $this->denyConditionalAction($resource->configureActions()->get('edit'), $entity);
            $this->denyResourcePermission(AdminPermission::Edit, $resource, $entity);
            $oldUploadFilenames = $this->snapshotFileFieldValues($resource->configureFields(), $entity);
        } else {
            throw $this->createNotFoundException(sprintf('Unknown inline modal action "%s".', $action));
        }

        $fieldCollection = $resource->configureFields();
        $form = $this->buildEntityForm($fieldCollection, $entity, $resource, 'modal_' . $action);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $this->finalizeFileUploads($form, $fieldCollection, $entity, $oldUploadFilenames);

                if ($action === 'create') {
                    $this->dataProvider->persist($entity);
                }

                $this->dataProvider->flush();
            } catch (\LogicException|\InvalidArgumentException $e) {
                $this->em?->clear();
                $this->addFlash('error', $e->getMessage());

                return $this->render('@LumineAdmin/resource/modal_crud_form.html.twig', [
                    'form' => $form,
                    'resource' => $resource,
                    'resourceSlug' => $resourceSlug,
                    'action' => $action,
                    'id' => $id,
                    'fieldSections' => $this->buildFormSections($fieldCollection),
                ], new Response(status: 422));
            }

            $flashKey = $action === 'create' ? 'flash.created' : 'flash.updated';
            $this->addFlash('success', $this->translator->trans($flashKey, ['%label%' => $this->translator->trans($resource->getLabel())], 'LumineAdminBundle'));

            return $this->redirectToRoute('admin_resource_list', ['resourceSlug' => $resourceSlug]);
        }

        return $this->render('@LumineAdmin/resource/modal_crud_form.html.twig', [
            'form' => $form,
            'resource' => $resource,
            'resourceSlug' => $resourceSlug,
            'action' => $action,
            'id' => $id,
            'fieldSections' => $this->buildFormSections($fieldCollection),
        ], new Response(status: 422));
    }

    public function modalActionForm(string $resourceSlug, int|string $id, string $action, Request $request): Response
    {
        $this->denyAccessUnlessGranted($this->security['guard_role']);

        $resource = $this->getResource($resourceSlug);
        $modalActions = $resource->configureModalActions();

        if (!$modalActions->has($action)) {
            throw $this->createNotFoundException(sprintf('Modal action "%s" not found.', $action));
        }

        $modalAction = $modalActions->get($action);

        $requiredRole = $modalAction->getRequiredRole();
        if ($requiredRole !== null) {
            $this->denyAccessUnlessGranted($requiredRole);
        }

        $entity = $this->findEntityOrThrow($resource, $id);

        $this->denyConditionalAction($modalAction, $entity);

        if ($modalAction->checksRecordPermission()) {
            $this->denyResourcePermission(AdminPermission::Edit, $resource, $entity);
        }

        $form = $this->buildModalActionForm($modalAction->getFields(), $resourceSlug, $action, $id);

        return $this->render('@LumineAdmin/resource/modal_action_form.html.twig', [
            'form' => $form,
            'modalAction' => $modalAction,
            'resourceSlug' => $resourceSlug,
            'id' => $id,
            'action' => $action,
        ]);
    }

    public function modalActionSubmit(string $resourceSlug, int|string $id, string $action, Request $request): Response
    {
        $this->denyAccessUnlessGranted($this->security['guard_role']);

        $resource = $this->getResource($resourceSlug);
        $modalActions = $resource->configureModalActions();

        if (!$modalActions->has($action)) {
            throw $this->createNotFoundException(sprintf('Modal action "%s" not found.', $action));
        }

        $modalAction = $modalActions->get($action);

        $requiredRole = $modalAction->getRequiredRole();
        if ($requiredRole !== null) {
            $this->denyAccessUnlessGranted($requiredRole);
        }

        $entity = $this->findEntityOrThrow($resource, $id);

        $this->denyConditionalAction($modalAction, $entity);

        if ($modalAction->checksRecordPermission()) {
            $this->denyResourcePermission(AdminPermission::Edit, $resource, $entity);
        }

        $form = $this->buildModalActionForm($modalAction->getFields(), $resourceSlug, $action, $id);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $secondaryActionName = $request->request->getString('_secondary_action', '');
            try {
                $this->executeInTransaction(fn () => $modalAction->execute($entity, $form->getData(), $this->dataProvider, $secondaryActionName));
            } catch (ActionInterruptedException $e) {
                $this->addFlash('error', $this->translateActionInterruption($e));

                return $this->render('@LumineAdmin/resource/modal_action_form.html.twig', [
                    'form' => $form,
                    'modalAction' => $modalAction,
                    'resourceSlug' => $resourceSlug,
                    'id' => $id,
                    'action' => $action,
                ], new Response(status: 422));
            } catch (\LogicException|\InvalidArgumentException $e) {
                $this->addFlash('error', $e->getMessage());

                return $this->render('@LumineAdmin/resource/modal_action_form.html.twig', [
                    'form' => $form,
                    'modalAction' => $modalAction,
                    'resourceSlug' => $resourceSlug,
                    'id' => $id,
                    'action' => $action,
                ], new Response(status: 422));
            } catch (\Throwable) {
                $this->addFlash('error', $this->translator->trans('flash.modal_action_error', [], 'LumineAdminBundle'));

                return $this->render('@LumineAdmin/resource/modal_action_form.html.twig', [
                    'form' => $form,
                    'modalAction' => $modalAction,
                    'resourceSlug' => $resourceSlug,
                    'id' => $id,
                    'action' => $action,
                ], new Response(status: 422));
            }

            $this->addFlash('success', $this->translator->trans('flash.modal_action_done', ['%label%' => $this->translator->trans($modalAction->getLabel())], 'LumineAdminBundle'));

            return $this->redirectToRoute('admin_resource_list', ['resourceSlug' => $resourceSlug]);
        }

        return $this->render('@LumineAdmin/resource/modal_action_form.html.twig', [
            'form' => $form,
            'modalAction' => $modalAction,
            'resourceSlug' => $resourceSlug,
            'id' => $id,
            'action' => $action,
        ], new Response(status: 422));
    }

    private function executeInTransaction(callable $action): void
    {
        // BKL-264: without doctrine/orm there is no Doctrine transaction — run the
        // action and let the DataProvider persist. Bulk/modal actions lose
        // transactional rollback but do not fatal.
        if ($this->em === null) {
            $action();
            $this->dataProvider->flush();

            return;
        }

        try {
            $this->em->getConnection()->transactional(function () use ($action): void {
                $action();
                $this->em->flush();
            });
        } catch (\Throwable $e) {
            $this->em->clear();

            throw $e;
        }
    }

    private function translateActionInterruption(ActionInterruptedException $exception): string
    {
        $reason = $exception->getReason();

        return $reason instanceof TranslatableInterface ? $reason->trans($this->translator) : $reason;
    }

    private function buildModalActionForm(array $fields, string $resourceSlug, string $action, int|string $id): \Symfony\Component\Form\FormInterface
    {
        $builder = $this->createFormBuilder(null, [
            'attr' => ['novalidate' => 'novalidate'],
            'action' => $this->generateUrl('admin_modal_action_submit', [
                'resourceSlug' => $resourceSlug,
                'id' => $id,
                'action' => $action,
            ]),
        ]);

        foreach ($fields as $field) {
            $builder->add($field->getName(), $field->getFormType(), $this->inlineCreateAccess->withoutUnauthorizedInlineCreate($field, $field->getFormOptions()));
        }

        return $builder->getForm();
    }

    private function buildEntityForm(FieldCollection $collection, object $entity, ?AbstractResource $resource = null, string $operation = ''): \Symfony\Component\Form\FormInterface
    {
        $formOptions = ['attr' => ['novalidate' => 'novalidate']];
        if ($resource !== null && $operation !== '') {
            $formOptions = array_merge($resource->configureFormOptions($operation), $formOptions);
        }

        $this->fieldPermissionValidationGuard->assertNoUnfixableViolation($collection, $entity, $formOptions);

        $builder = $this->createFormBuilder($entity, $formOptions);

        $formFields = $collection->getFormFields($this->sfSecurity);
        foreach ($formFields as $field) {
            $options = $this->inlineCreateAccess->withoutUnauthorizedInlineCreate($field, $field->getFormOptions());
            if ($field->isReadOnly($this->sfSecurity)) {
                $options['disabled'] = true;
            }
            $builder->add($field->getName(), $field->getFormType(), $options);
        }

        $builder->addEventSubscriber(new ComputedFieldListener($formFields, $this->accessor));

        return $builder->getForm();
    }

    /** @return array<string, string|null> */
    private function snapshotFileFieldValues(FieldCollection $collection, object $entity): array
    {
        $filenames = [];

        foreach ($collection->getFormFields($this->sfSecurity) as $field) {
            if (!$field instanceof FileField) {
                continue;
            }

            try {
                $value = $this->accessor->getValue($entity, $field->getName());
            } catch (\Throwable) {
                $value = null;
            }

            $filenames[$field->getName()] = is_string($value) && $value !== '' ? $value : null;
        }

        return $filenames;
    }

    /** @param array<string, string|null> $oldFilenames */
    private function finalizeFileUploads(FormInterface $form, FieldCollection $collection, object $entity, array $oldFilenames): void
    {
        foreach ($collection->getFormFields($this->sfSecurity) as $field) {
            if (!$field instanceof FileField || !$form->has($field->getName())) {
                continue;
            }

            $uploadForm = $form->get($field->getName());
            if (!$uploadForm->has('file')) {
                continue;
            }

            $uploadedFile = $uploadForm->get('file')->getData();
            if (!$uploadedFile instanceof UploadedFile) {
                continue;
            }

            $filename = $this->accessor->getValue($entity, $field->getName());
            if (!is_string($filename) || $filename === '') {
                continue;
            }

            $options = $field->getFormOptions();
            $absoluteDir = $this->projectDir . '/public/' . $options['upload_dir'];
            $this->ensureUploadDirectory($absoluteDir);
            $uploadedFile->move($absoluteDir, $filename);

            if (($options['delete_orphans'] ?? false) && ($oldFilenames[$field->getName()] ?? null) !== null) {
                $oldPath = $absoluteDir . '/' . basename($oldFilenames[$field->getName()]);
                if (is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }
        }
    }

    private function ensureUploadDirectory(string $absoluteDir): void
    {
        if (!is_dir($absoluteDir) && !@mkdir($absoluteDir, 0o775, true) && !is_dir($absoluteDir)) {
            throw new \RuntimeException(sprintf(
                'Unable to create upload directory "%s". Ensure the directory exists and is writable by the PHP process.',
                $absoluteDir,
            ));
        }

        if (!is_writable($absoluteDir)) {
            throw new \RuntimeException(sprintf(
                'Upload directory "%s" is not writable by the PHP process.',
                $absoluteDir,
            ));
        }
    }

    private function resolvePostSubmitRedirect(
        string $redirectToken,
        string $resourceSlug,
        object $entity,
        AbstractResource $resource,
        bool $hasShowAction = false,
    ): Response {
        $entityId = $resource->getEntityIdentifier($entity);

        return match ($redirectToken) {
            'edit' => $this->redirectToRoute('admin_resource_edit', [
                'resourceSlug' => $resourceSlug,
                'id'           => $entityId,
            ]),
            'new' => $this->redirectToRoute('admin_resource_new', [
                'resourceSlug' => $resourceSlug,
            ]),
            'show' => $hasShowAction
                ? $this->redirectToRoute('admin_resource_show', [
                    'resourceSlug' => $resourceSlug,
                    'id'           => $entityId,
                  ])
                : $this->redirectToRoute('admin_resource_list', ['resourceSlug' => $resourceSlug]),
            default => $this->redirectToRoute('admin_resource_list', ['resourceSlug' => $resourceSlug]),
        };
    }

    private function getLocalRedirectPath(Request $request): ?string
    {
        return LocalRedirectPath::sanitize($request->query->getString('_redirect'));
    }

    private function shouldDispatch(string $operation): bool
    {
        return $this->eventsConfig['enabled'] && ($this->eventsConfig[$operation] ?? false);
    }

    /**
     * Resolves a mixed list of WidgetInterface instances and class-string<WidgetInterface> into WidgetInterface instances.
     *
     * Class-strings are resolved from the widget service locator (services tagged lumine_admin.widget).
     *
     * @param array<\LumineAdmin\Dashboard\Widget\WidgetInterface|class-string<\LumineAdmin\Dashboard\Widget\WidgetInterface>> $rawWidgets
     * @return \LumineAdmin\Dashboard\Widget\WidgetInterface[]
     */
    private function resolveWidgets(array $rawWidgets): array
    {
        $widgets = [];
        foreach ($rawWidgets as $widget) {
            if (is_string($widget)) {
                if (!$this->widgetLocator->has($widget)) {
                    throw new \LogicException(sprintf(
                        'Widget class "%s" is not registered as a service. Ensure it implements WidgetInterface and is autowired.',
                        $widget,
                    ));
                }
                $resolved = $this->widgetLocator->get($widget);
                if (!$resolved instanceof \LumineAdmin\Dashboard\Widget\WidgetInterface) {
                    throw new \LogicException(sprintf(
                        'Service "%s" is tagged as "lumine_admin.widget" but does not implement WidgetInterface.',
                        $widget,
                    ));
                }
                $widget = $resolved;
            }
            $widgets[] = $widget;
        }

        return $widgets;
    }
}
