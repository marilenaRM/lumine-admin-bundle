<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Functional;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use LumineAdmin\Registry\ResourceRegistry;
use LumineAdmin\Resource\AbstractResource;
use LumineAdmin\Tests\Application\Entity\Note;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

/**
 * BKL-392: softDelete() and restore() must write through a real Doctrine proxy of an
 * entity that has a private 'deletedAt' and does not implement SoftDeletableInterface.
 */
final class SoftDeleteProxyFunctionalTest extends KernelTestCase
{
    private EntityManagerInterface $em;
    private AbstractResource $resource;

    public static function setUpBeforeClass(): void
    {
        static::bootKernel();
        $em = static::getContainer()->get(EntityManagerInterface::class);
        $conn = $em->getConnection();
        $conn->executeStatement('DROP SCHEMA IF EXISTS public CASCADE');
        $conn->executeStatement('CREATE SCHEMA public');
        $conn->executeStatement('GRANT ALL ON SCHEMA public TO PUBLIC');
        (new SchemaTool($em))->createSchema($em->getMetadataFactory()->getAllMetadata());
        static::ensureKernelShutdown();
    }

    protected function setUp(): void
    {
        parent::setUp();
        static::bootKernel();
        $this->em = static::getContainer()->get(EntityManagerInterface::class);
        $this->em->getConnection()->executeStatement('TRUNCATE TABLE "user", product, category, tag, article, media, setting, "order", order_item, note, admin_test_code_named_record RESTART IDENTITY CASCADE');
        $this->em->clear();

        $resource = static::getContainer()->get(ResourceRegistry::class)->findByEntityClass(Note::class);
        self::assertNotNull($resource);
        $this->resource = $resource;
    }

    public function testSoftDeleteOnAnInitializedProxyPersistsDeletedAt(): void
    {
        $id = $this->persistNote(false);

        $proxy = $this->proxyOf($id);
        $this->em->initializeObject($proxy);

        $this->resource->softDelete($proxy);
        $this->em->flush();
        $this->em->clear();

        self::assertNotNull($this->em->find(Note::class, $id)?->getDeletedAt());
    }

    public function testSoftDeleteOnAnUninitializedProxyPersistsDeletedAt(): void
    {
        $id = $this->persistNote(false);

        $proxy = $this->proxyOf($id);

        $this->resource->softDelete($proxy);
        $this->em->flush();
        $this->em->clear();

        self::assertNotNull($this->em->find(Note::class, $id)?->getDeletedAt());
    }

    public function testRestoreOnAProxyPersistsNullDeletedAt(): void
    {
        $id = $this->persistNote(true);

        $proxy = $this->proxyOf($id);

        $this->resource->restore($proxy);
        $this->em->flush();
        $this->em->clear();

        self::assertNull($this->em->find(Note::class, $id)?->getDeletedAt());
    }

    private function persistNote(bool $deleted): int
    {
        $note = (new Note())->setTitle('Proxy note');
        if ($deleted) {
            $note->setDeletedAt(new \DateTimeImmutable());
        }
        $this->em->persist($note);
        $this->em->flush();
        $id = $note->getId();
        $this->em->clear();

        return $id;
    }

    private function proxyOf(int $id): Note
    {
        $proxy = $this->em->getReference(Note::class, $id);
        if ($proxy::class === Note::class) {
            self::markTestSkipped('Native lazy objects are enabled on this PHP/ORM configuration: getReference() returns the entity class directly, with no distinct proxy class to reproduce this regression against.');
        }

        return $proxy;
    }
}
