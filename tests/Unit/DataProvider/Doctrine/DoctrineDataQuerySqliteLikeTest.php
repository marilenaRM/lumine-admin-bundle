<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Unit\DataProvider\Doctrine;

use Doctrine\DBAL\DriverManager;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\ORMSetup;
use Doctrine\ORM\Tools\SchemaTool;
use LumineAdmin\DataProvider\Criteria\Comparison;
use LumineAdmin\DataProvider\Criteria\Operator;
use LumineAdmin\DataProvider\Doctrine\DoctrineDataQuery;
use LumineAdmin\Tests\Fixtures\Entity\Product;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * SQLite has no default LIKE escape character, so a pattern escaped for another platform
 * matches nothing there: this proves the explicit ESCAPE clause end to end, with production code.
 */
final class DoctrineDataQuerySqliteLikeTest extends TestCase
{
    private const NAMES = [
        '100% Match',
        '100X Match',
        'SKU_A',
        'SKUXA',
        'Path a\\b',
        'Path ab',
        'Bang a!b',
        'Bang a!!b',
    ];

    private static EntityManager $em;

    public static function setUpBeforeClass(): void
    {
        $config = ORMSetup::createAttributeMetadataConfiguration(
            paths: [\dirname(__DIR__, 3) . '/Fixtures/Entity'],
            isDevMode: true,
        );

        // See DoctrineResourceMetadataTest: PHP 8.4 native lazy objects, guarded for the 8.3 matrix.
        if (\PHP_VERSION_ID >= 80400 && method_exists($config, 'enableNativeLazyObjects')) {
            $config->enableNativeLazyObjects(true);
        }

        $connection = DriverManager::getConnection(['driver' => 'pdo_sqlite', 'memory' => true], $config);
        self::$em = new EntityManager($connection, $config);

        (new SchemaTool(self::$em))->createSchema([self::$em->getClassMetadata(Product::class)]);

        foreach (self::NAMES as $name) {
            self::$em->persist((new Product())->setName($name)->setPrice('9.99'));
        }
        self::$em->flush();
    }

    /**
     * @param list<string> $expected
     */
    #[DataProvider('provideLiteralMatches')]
    public function testMatchesSpecialCharactersLiterally(Operator $operator, string $value, array $expected): void
    {
        $query = new DoctrineDataQuery(self::$em->createQueryBuilder()->select('e')->from(Product::class, 'e'));
        $query->where(new Comparison('e.name', $operator, $value));

        /** @var list<Product> $products */
        $products = $query->getQueryBuilder()->getQuery()->getResult();
        $names = array_map(static fn (Product $product): string => $product->getName(), $products);
        sort($names);

        self::assertSame($expected, $names);
    }

    /**
     * @return iterable<string, array{Operator, string, list<string>}>
     */
    public static function provideLiteralMatches(): iterable
    {
        $without = static function (string $excluded): array {
            $names = array_values(array_diff(self::NAMES, [$excluded]));
            sort($names);

            return $names;
        };

        yield 'contains percent' => [Operator::Contains, '100%', ['100% Match']];
        yield 'contains underscore' => [Operator::Contains, 'SKU_', ['SKU_A']];
        yield 'contains backslash' => [Operator::Contains, 'a\\b', ['Path a\\b']];
        yield 'contains escape character' => [Operator::Contains, 'a!b', ['Bang a!b']];
        yield 'not contains percent' => [Operator::NotContains, '100%', $without('100% Match')];
        yield 'starts with percent' => [Operator::StartsWith, '100%', ['100% Match']];
        yield 'ends with underscore' => [Operator::EndsWith, '_A', ['SKU_A']];
    }
}
