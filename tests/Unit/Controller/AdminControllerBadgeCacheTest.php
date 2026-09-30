<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Unit\Controller;

use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerInterface;
use LumineAdmin\Action\ActionCollection;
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
use LumineAdmin\Security\InlineCreateAccess;
use LumineAdmin\Service\ExportService;
use LumineAdmin\DataProvider\DataProviderInterface;
use LumineAdmin\DataProvider\Doctrine\DoctrineOrmDataProvider;
use LumineAdmin\Service\ImportService;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\PropertyAccess\PropertyAccessor;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

final class AdminControllerBadgeCacheTest extends TestCase
{
    public function testBadgeCallbackInvokedOnceForTwoResolveNavigationCalls(): void
    {
        $em = $this->createMock(EntityManagerInterface::class);

        $resource = new class extends AbstractResource {
            public int $calls = 0;

            public function __construct()
            {
                parent::__construct();
                $this->setBadge(function (): int {
                    ++$this->calls;
                    return 5;
                });
            }

            public function getEntityClass(): string { return \stdClass::class; }
            public function configureFields(): FieldCollection { return FieldCollection::make(); }
            public function configureActions(): ActionCollection { return ActionCollection::make(); }
        };

        $registry = new ResourceRegistry([$resource]);
        $dashboardRegistry = new DashboardRegistry([]);
        $pageRegistry = new AdminPageRegistry([]);

        $security = $this->createMock(Security::class);
        $security->method('isGranted')->willReturn(true);

        $urlGenerator = $this->createMock(UrlGeneratorInterface::class);
        $urlGenerator->method('generate')->willReturn('/admin');

        $navigationResolver = new NavigationResolver($dashboardRegistry, $registry, $em, $pageRegistry, $security, $urlGenerator);

        $controller = new AdminController(
            $registry,
            $dashboardRegistry,
            $em,
            $this->createMock(DataProviderInterface::class),
            new PropertyAccessor(),
            $this->createMock(TranslatorInterface::class),
            $security,
            ['guard_role' => 'ROLE_ADMIN'],
            \dirname(__DIR__, 3) . '/tests/Application',
            $this->createMock(EventDispatcherInterface::class),
            ['enabled' => true, 'create' => true, 'update' => true, 'delete' => true],
            $pageRegistry,
            new ExportService(new DoctrineOrmDataProvider($em), new PropertyAccessor(), $this->createMock(TranslatorInterface::class)),
            new ImportService(new DoctrineOrmDataProvider($em)),
            $navigationResolver,
            new FormSectionBuilder($security),
            new FieldPermissionValidationGuard($security, null, false),
            new InfolistRenderer(new PropertyAccessor()),
            $this->createMock(ContainerInterface::class),
            new InlineCreateAccess($security, $registry),
        );

        $resolveNavigation = new \ReflectionMethod($controller, 'resolveNavigation');

        $resolveNavigation->invoke($controller);
        $resolveNavigation->invoke($controller);

        self::assertSame(1, $resource->calls);
    }
}
