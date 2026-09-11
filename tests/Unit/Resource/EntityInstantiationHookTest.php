<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Unit\Resource;

use LumineAdmin\Action\ActionCollection;
use LumineAdmin\Field\FieldCollection;
use LumineAdmin\Resource\AbstractResource;
use PHPUnit\Framework\TestCase;

/**
 * BKL-289 — pins AbstractResource::instantiateEntity() as the single creation path.
 *
 * Every create path used to hardcode the instantiation of the entity class, so a
 * resource had no say in how a blank record is built. The hook exists to give it
 * one, and is only worth anything if no path bypasses it.
 */
final class EntityInstantiationHookTest extends TestCase
{
    /**
     * Number of creation paths that build a blank record: AdminController::new(),
     * the `create` branches of modalCrudForm() and modalCrudSubmit(), and
     * InlineCreateController's inlineCreateForm()/inlineCreateSubmit().
     *
     * The count is hardcoded on purpose: a new creation path must consciously
     * update it, which is the moment to check it goes through the hook too.
     */
    private const CREATION_PATHS = 5;

    /** @return list<string> */
    private static function controllerFiles(): array
    {
        return [
            \dirname(__DIR__, 3) . '/src/Controller/AdminController.php',
            \dirname(__DIR__, 3) . '/src/Controller/InlineCreateController.php',
        ];
    }

    public function testNoCreationPathOutsideTheHookHardcodesTheEntityInstantiation(): void
    {
        // The historical idiom, assembled at runtime so this file does not itself
        // count as an occurrence.
        $hardcodedIdiom = 'new $' . 'entityClass';
        $srcDir = \dirname(__DIR__, 3) . '/src';

        // AbstractResource is where the idiom now legitimately lives — it *is* the
        // default implementation of the hook. Excluding it by path, rather than
        // requiring zero occurrences everywhere, keeps the assertion about call sites
        // instead of forcing the hook's own body to spell its local differently to
        // dodge a string search.
        $hookHome = $srcDir . '/Resource/AbstractResource.php';
        self::assertFileExists($hookHome);

        $occurrences = [];
        /** @var \SplFileInfo $file */
        foreach (new \RegexIterator(new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($srcDir)), '/\.php$/') as $file) {
            if ($file->getPathname() === $hookHome) {
                continue;
            }
            if (str_contains((string) file_get_contents($file->getPathname()), $hardcodedIdiom)) {
                $occurrences[] = $file->getPathname();
            }
        }

        self::assertSame(
            [],
            $occurrences,
            sprintf('"%s" must not appear under src/ outside AbstractResource::instantiateEntity() — route creation through that hook.', $hardcodedIdiom),
        );
    }

    public function testTheHookItselfStillCarriesTheDefaultInstantiation(): void
    {
        // Pins the exclusion above: it is scoped to the one file that must contain the
        // idiom, so the exclusion cannot quietly become a blanket amnesty.
        $hookHome = \dirname(__DIR__, 3) . '/src/Resource/AbstractResource.php';

        self::assertStringContainsString(
            'new $' . 'entityClass',
            (string) file_get_contents($hookHome),
            'AbstractResource::instantiateEntity() no longer instantiates the entity class; the exclusion in the guard above is now unjustified.',
        );
    }

    public function testEveryCreationPathGoesThroughTheHook(): void
    {
        $calls = 0;
        foreach (self::controllerFiles() as $path) {
            self::assertFileExists($path);
            $calls += substr_count((string) file_get_contents($path), '->instantiateEntity()');
        }

        self::assertSame(
            self::CREATION_PATHS,
            $calls,
            'A creation path was added or removed: route it through instantiateEntity() and update CREATION_PATHS.',
        );
    }

    public function testDefaultReturnsAFreshInstanceOfTheEntityClass(): void
    {
        $resource = new class extends AbstractResource {
            public function getEntityClass(): string { return \ArrayObject::class; }
            public function configureFields(): FieldCollection { return FieldCollection::make(); }
            public function configureActions(): ActionCollection { return ActionCollection::make(); }
        };

        $first = $resource->instantiateEntity();

        self::assertInstanceOf(\ArrayObject::class, $first);
        self::assertNotSame($first, $resource->instantiateEntity(), 'Each call must yield a distinct blank record.');
    }

    public function testAResourceMayOverrideTheDefaultInstantiation(): void
    {
        $resource = new class extends AbstractResource {
            public function getEntityClass(): string { return \ArrayObject::class; }
            public function configureFields(): FieldCollection { return FieldCollection::make(); }
            public function configureActions(): ActionCollection { return ActionCollection::make(); }

            public function instantiateEntity(): object
            {
                return new \ArrayObject(['seeded' => true]);
            }
        };

        $entity = $resource->instantiateEntity();

        self::assertInstanceOf(\ArrayObject::class, $entity);
        self::assertSame(['seeded' => true], $entity->getArrayCopy());
    }
}
