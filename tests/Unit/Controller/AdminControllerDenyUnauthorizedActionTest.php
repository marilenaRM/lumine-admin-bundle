<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Unit\Controller;

use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerInterface;
use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Action\ActionInterface;
use LumineAdmin\Controller\AdminController;
use LumineAdmin\Dashboard\DashboardRegistry;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Field\FieldPermissionValidationGuard;
use LumineAdmin\Field\FormSectionBuilder;
use LumineAdmin\Navigation\NavigationResolver;
use LumineAdmin\Page\AdminPageRegistry;
use LumineAdmin\Registry\ResourceRegistry;
use LumineAdmin\Resource\AbstractResource;
use LumineAdmin\Infolist\InfolistRenderer;
use LumineAdmin\DataProvider\DataProviderInterface;
use LumineAdmin\DataProvider\Doctrine\DoctrineOrmDataProvider;
use LumineAdmin\Security\InlineCreateAccess;
use LumineAdmin\Service\ExportService;
use LumineAdmin\Service\ImportService;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\PropertyAccess\PropertyAccessor;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

final class AdminControllerDenyUnauthorizedActionTest extends TestCase
{
    public function testUnknownActionNameThrowsLogicExceptionNotUnhandledMatchError(): void
    {
        $customAction = new class implements ActionInterface {
            public function getName(): string { return 'custom_action'; }
            public function getLabel(): string { return 'Custom'; }
            public function getIcon(): string { return ''; }
            public function getRequiredRole(): ?string { return null; }
        };

        $resource = new class($customAction) extends AbstractResource {
            public function __construct(private readonly ActionInterface $action)
            {
                parent::__construct();
            }

            public function getEntityClass(): string { return \stdClass::class; }
            public function configureFields(): FieldCollection { return FieldCollection::make(); }
            public function configureActions(): ActionCollection { return ActionCollection::make([$this->action]); }
        };

        $registry = new ResourceRegistry([$resource]);
        $security = $this->createMock(Security::class);
        $security->method('isGranted')->willReturn(true);

        $em = $this->createMock(EntityManagerInterface::class);

        $controller = new AdminController(
            $registry,
            new DashboardRegistry([]),
            $em,
            $this->createMock(DataProviderInterface::class),
            new PropertyAccessor(),
            $this->createMock(TranslatorInterface::class),
            $security,
            ['guard_role' => 'ROLE_ADMIN'],
            \dirname(__DIR__, 3) . '/tests/Application',
            $this->createMock(EventDispatcherInterface::class),
            ['enabled' => true, 'create' => true, 'update' => true, 'delete' => true],
            new AdminPageRegistry([]),
            new ExportService(new DoctrineOrmDataProvider($em), new PropertyAccessor(), $this->createMock(TranslatorInterface::class)),
            new ImportService(new DoctrineOrmDataProvider($em)),
            new NavigationResolver(new DashboardRegistry([]), $registry, $em, new AdminPageRegistry([]), $security, $this->createStub(UrlGeneratorInterface::class)),
            new FormSectionBuilder($security),
            new FieldPermissionValidationGuard($security, null, false),
            new InfolistRenderer(new PropertyAccessor()),
            $this->createMock(ContainerInterface::class),
            new InlineCreateAccess($security, $registry),
        );

        $method = new \ReflectionMethod($controller, 'denyUnauthorizedAction');

        $this->expectException(\LogicException::class);
        $this->expectExceptionMessageMatches('/No AdminPermission mapped for action "custom_action"/');

        $method->invoke($controller, $resource, 'custom_action');
    }
}
