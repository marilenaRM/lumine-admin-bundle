<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Unit\Documentation;

use LumineAdmin\Action\BadgeCapableTrait;
use LumineAdmin\Action\BulkAction;
use LumineAdmin\Action\ModalAction;
use LumineAdmin\Action\ModalSecondaryAction;
use LumineAdmin\DataProvider\DataProviderInterface;
use LumineAdmin\DataProvider\ResourceMetadataInterface;
use LumineAdmin\Relation\AbstractRelationManager;
use LumineAdmin\Resource\AbstractResource;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Pins the documented callable and override signatures to what the bundle really calls.
 *
 * The drift has shipped, more than once: modal handlers, the `ImportAction` handler and
 * action badge callables were documented as receiving an `EntityManagerInterface` although
 * the bundle hands them a `DataProviderInterface` (found by the BKL-371 review, then BKL-375),
 * and `findDataCollection()`, `findDataItem()` and `getRelatedEntityClass()` were documented
 * with an entity-manager parameter they do not have (BKL-388). A reader copying such an
 * example gets a `TypeError` at runtime, and for badges even that is swallowed and rendered
 * as `0`. Nothing else in the suite reads the docs, so review was the only net.
 *
 * Three rules, each applied to every scanned file:
 *  1. a closure passed to `handle()`, `action()`, `withHandler()` or `withBadge()`, or as the
 *     second argument of `BulkAction::make($name, $handler)`, must not type a parameter
 *     `EntityManagerInterface`, and its parameter list must be parseable;
 *  2. a `findDataCollection`, `findDataItem` or `getRelatedEntityClass` override declared in
 *     a php block must match the reflected parameter count and type names. Deliberately
 *     limited to these three methods: other overridden methods in the docs legitimately
 *     differ in count (defaults, optional hooks), so widening it would only produce noise;
 *  3. prose mentions (ARCHITECTURE trees, tables) of those signatures typed with the entity
 *     manager, and the `(entity, data, em)` shorthand, are forbidden anywhere in the text.
 *
 * Deliberately narrow: closures that legitimately receive the entity manager are NOT flagged
 * (`StatsCard::withValue()`/`withData()`, widget `resolve()`, `AbstractResource::setBadge()`,
 * `SelectFilter::options()`, `buildFilteredQueryBuilder()`). The reflection anchors below tie
 * rule 1 to the code: if the bundle stops feeding a data provider, they fail first.
 * `ImportAction::withHandler()` has no reflectable call site (the handler is invoked inside
 * `ImportService`), so it relies on the claim in `docs/public-api.md` and the rule itself.
 *
 * `website/src/content/docs/` is a second, hand-maintained copy of the docs and is scanned
 * too: a fix scoped to `docs/` leaves the public site wrong.
 */
final class DocumentedCallableSignaturesTest extends TestCase
{
    private const CALLABLE_METHODS = ['handle', 'action', 'withHandler', 'withBadge'];
    private const OVERRIDES = [
        'findDataCollection' => AbstractResource::class,
        'findDataItem' => AbstractResource::class,
        'getRelatedEntityClass' => AbstractRelationManager::class,
    ];

    public function testFileGroupsAreNotEmpty(): void
    {
        $groups = self::fileGroups();
        self::assertNotEmpty($groups['docs'], 'No docs/*.md file found: the scan would be vacuous.');
        self::assertNotEmpty($groups['website'], 'No file found under website/src/content/docs: the scan would be vacuous.');
        self::assertCount(4, $groups['root'], 'Expected ARCHITECTURE.md, ARCHITECTURE.en.md, README.md and INTEGRATION.md.');
    }

    public function testDocsScanFindsPhpBlocksAndNoUnclosedFence(): void
    {
        $blocks = 0;
        $errors = [];
        foreach (self::allFiles() as $file => $text) {
            $scan = self::scanFences($text);
            $blocks += \count(array_filter($scan['blocks'], static fn (array $b): bool => str_starts_with($b['lang'], 'php')));
            foreach ($scan['errors'] as $error) {
                $errors[] = \sprintf('%s:%s', $file, $error);
            }
        }

        self::assertSame([], $errors, "Unclosed fenced code blocks:\n" . implode("\n", $errors));
        self::assertGreaterThan(0, $blocks, 'Found zero php fenced blocks: the scanner is broken or the docs moved.');
    }

    public function testNoDocumentedCallableOrOverrideContradictsTheCode(): void
    {
        $violations = [];
        foreach (self::allFiles() as $file => $text) {
            foreach (self::analyseFile($text) as $violation) {
                $violations[] = $file . ':' . $violation;
            }
        }

        self::assertSame(
            [],
            $violations,
            "Documented signatures that contradict the code:\n" . implode("\n", $violations)
            . "\nRemember that website/src/content/docs is a separate hand-maintained copy.",
        );
    }

    public function testReflectionAnchorsPinTheRuleToTheCode(): void
    {
        foreach ([
            [ModalAction::class, 'execute'],
            [ModalSecondaryAction::class, 'execute'],
            [BulkAction::class, 'execute'],
            [BadgeCapableTrait::class, 'resolveBadge'],
        ] as [$class, $method]) {
            $types = array_map(
                static fn (\ReflectionParameter $p): string => (string) $p->getType(),
                (new \ReflectionMethod($class, $method))->getParameters(),
            );
            self::assertContains(DataProviderInterface::class, $types, \sprintf('%s::%s no longer receives a DataProviderInterface.', $class, $method));
        }

        $collection = new \ReflectionMethod(AbstractResource::class, 'findDataCollection');
        self::assertSame(0, $collection->getNumberOfParameters());
        $item = new \ReflectionMethod(AbstractResource::class, 'findDataItem');
        self::assertSame(1, $item->getNumberOfParameters());
        self::assertSame('id', $item->getParameters()[0]->getName());
        $related = new \ReflectionMethod(AbstractRelationManager::class, 'getRelatedEntityClass');
        self::assertSame(1, $related->getNumberOfParameters());
        self::assertSame(ResourceMetadataInterface::class, (string) $related->getParameters()[0]->getType());
    }

    public function testFenceScannerReportsAnUnclosedFence(): void
    {
        $scan = self::scanFences("text\n```php\n\$a = 1;\n");
        self::assertNotSame([], $scan['errors']);
        self::assertSame([], self::scanFences("```php\n\$a = 1;\n```\n")['errors']);
    }

    /**
     * @param list<string> $expectedFragments substrings each expected violation must contain (empty = none)
     */
    #[DataProvider('snippets')]
    public function testDetectorsFlagKnownBadAndSpareKnownGood(string $snippet, array $expectedFragments): void
    {
        $violations = self::analyseFile("```php\n" . $snippet . "\n```\n");

        if ([] === $expectedFragments) {
            self::assertSame([], $violations);

            return;
        }
        self::assertNotSame([], $violations, 'Expected a violation for: ' . $snippet);
        foreach ($expectedFragments as $fragment) {
            self::assertStringContainsString($fragment, implode("\n", $violations));
        }
    }

    /**
     * @return iterable<string, array{string, list<string>}>
     */
    public static function snippets(): iterable
    {
        yield 'bad: modal handler typed EM' => ['->handle(static function (object $r, array $d, EntityManagerInterface $em): void {})', ['EntityManagerInterface']];
        yield 'bad: modal action() FQCN' => ['->action(fn (object $r, array $d, \Doctrine\ORM\EntityManagerInterface $em) => 1)', ['EntityManagerInterface']];
        yield 'bad: multi-line handler' => ["->handle(\n    static function (\n        object \$record,\n        array \$data,\n        EntityManagerInterface \$em\n    ): void {}\n)", ['EntityManagerInterface']];
        yield 'bad: BulkAction::make handler typed EM' => ["BulkAction::make('publish', function (array \$ids, EntityManagerInterface \$em, AbstractResource \$resource): void {})", ['EntityManagerInterface']];
        yield 'bad: BulkAction::make unparseable' => ["BulkAction::make('publish', function (array \$ids", ['unparseable']];
        yield 'bad: withHandler typed EM' => ['->withHandler(function (array $row, EntityManagerInterface $em): ?string { return null; })', ['EntityManagerInterface']];
        yield 'bad: withBadge typed EM' => ['->withBadge(fn(EntityManagerInterface $em) => 3)', ['EntityManagerInterface']];
        yield 'bad: unparseable call site' => ['->handle(static function (object $r, array $d', ['unparseable']];
        yield 'bad: findDataCollection typed EM' => ['public function findDataCollection(EntityManagerInterface $em): QueryBuilder {}', ['findDataCollection']];
        yield 'bad: findDataItem prose' => ['findDataItem(em, id): ?object', ['findDataItem']];
        yield 'bad: findDataCollection prose' => ['findDataCollection(em): QueryBuilder', ['findDataCollection']];
        yield 'bad: getRelatedEntityClass typed EM' => ['getRelatedEntityClass(EntityManagerInterface $em, object $p)', ['getRelatedEntityClass']];
        yield 'bad: shorthand' => ['# (entity, data, em) => void', ['(entity, data, em)']];
        yield 'good: DataProvider handler' => ['->handle(static function (object $r, array $d, DataProviderInterface $dataProvider): void {})', []];
        yield 'good: BulkAction::make handler' => ["BulkAction::make('publish', function (array \$ids, DataProviderInterface \$dataProvider, AbstractResource \$resource): void {})", []];
        yield 'good: StatsCard closure typed EM' => ['->withValue(fn (EntityManagerInterface $em) => $em->getRepository(A::class)->count([]))', []];
        yield 'good: setBadge closure typed EM' => ['$this->setBadge(fn (EntityManagerInterface $em) => 1);', []];
        yield 'good: options closure typed EM' => ['->options(fn (EntityManagerInterface $em) => [])', []];
        yield 'good: real overrides' => ["public function findDataCollection(): QueryBuilder {}\npublic function findDataItem(int|string \$id): ?object {}", []];
        yield 'good: buildFilteredQueryBuilder takes the EM' => ['$this->buildFilteredQueryBuilder($em, $fields, $criteria);', []];
    }

    /**
     * @return list<string> "line: message" entries
     */
    private static function analyseFile(string $text): array
    {
        $out = self::closureViolations($text);
        foreach (self::proseViolations($text) as $v) {
            $out[] = $v;
        }
        foreach (self::scanFences($text)['blocks'] as $block) {
            if (!str_starts_with($block['lang'], 'php')) {
                continue;
            }
            foreach (self::overrideViolations($block['content'], $block['line']) as $v) {
                $out[] = $v;
            }
        }

        return $out;
    }

    /**
     * Rule 1. Every `->NAME(` followed by a closure must have a parseable parameter list, none typed EM.
     *
     * @return list<string>
     */
    private static function closureViolations(string $text): array
    {
        $violations = [];
        $closure = '(?:static\s+)?(?:function|fn)\s*\(';
        $patterns = [
            '/->(?:' . implode('|', self::CALLABLE_METHODS) . ')\(\s*' . $closure . '/',
            '/\bBulkAction::make\(\s*(?:\'[^\']*\'|"[^"]*")\s*,\s*' . $closure . '/',
        ];
        $sites = [];
        foreach ($patterns as $pattern) {
            if (false === preg_match_all($pattern, $text, $matches, \PREG_OFFSET_CAPTURE)) {
                self::fail('Closure call-site pattern failed to compile.');
            }
            array_push($sites, ...$matches[0]);
        }

        foreach ($sites as [$match, $offset]) {
            $line = self::lineOf($text, $offset);
            $params = self::parseParameters($text, $offset + \strlen($match) - 1);
            if (null === $params) {
                $violations[] = \sprintf('%d: unparseable parameter list after %s', $line, trim($match));
                continue;
            }
            foreach ($params as $param) {
                if (null === $param['type']) {
                    $violations[] = \sprintf('%d: unparseable parameter "%s" after %s', $line, $param['raw'], trim($match));
                } elseif (1 === preg_match('/\bEntityManagerInterface\b/', $param['type'])) {
                    $violations[] = \sprintf('%d: %s callable typed %s, but the bundle passes a DataProviderInterface', $line, trim($match), $param['type']);
                }
            }
        }

        return $violations;
    }

    /**
     * Rule 3. Forbidden shorthands over the whole text, prose and tables included.
     *
     * @return list<string>
     */
    private static function proseViolations(string $text): array
    {
        $violations = [];
        foreach ([
            '/\b(findDataCollection|findDataItem|getRelatedEntityClass)\((?:em\b|\$em\b|EntityManagerInterface\b)/',
            '/\(entity, data, em\)/',
        ] as $pattern) {
            preg_match_all($pattern, $text, $matches, \PREG_OFFSET_CAPTURE);
            foreach ($matches[0] as [$match, $offset]) {
                $violations[] = \sprintf('%d: forbidden "%s"', self::lineOf($text, $offset), $match);
            }
        }

        return $violations;
    }

    /**
     * Rule 2. Overrides declared in a php block against the reflected signature.
     *
     * @return list<string>
     */
    private static function overrideViolations(string $php, int $firstLine): array
    {
        $violations = [];
        $pattern = '/function\s+(' . implode('|', array_keys(self::OVERRIDES)) . ')\s*\(/';
        preg_match_all($pattern, $php, $matches, \PREG_OFFSET_CAPTURE);

        foreach ($matches[1] as $i => [$name, ]) {
            $full = $matches[0][$i];
            $line = $firstLine + self::lineOf($php, $full[1]) - 1;
            $params = self::parseParameters($php, $full[1] + \strlen($full[0]) - 1);
            if (null === $params) {
                $violations[] = \sprintf('%d: unparseable %s() declaration', $line, $name);
                continue;
            }

            $real = array_map(
                static fn (\ReflectionParameter $p): string => self::normaliseType((string) $p->getType()),
                (new \ReflectionMethod(self::OVERRIDES[$name], $name))->getParameters(),
            );
            $documented = array_map(static fn (array $p): string => self::normaliseType((string) $p['type']), $params);

            if ($real !== $documented) {
                $violations[] = \sprintf(
                    '%d: %s() documented with (%s), the code declares (%s)',
                    $line,
                    $name,
                    implode(', ', $documented),
                    implode(', ', $real),
                );
            }
        }

        return $violations;
    }

    /**
     * Parses the parameter list whose opening parenthesis is at $open.
     *
     * @return list<array{raw: string, type: ?string}>|null null when the closing parenthesis is never found;
     *                                                       a parameter whose type cannot be read has type null
     */
    private static function parseParameters(string $text, int $open): ?array
    {
        $depth = 0;
        $parts = [];
        $current = '';
        $length = \strlen($text);

        for ($i = $open; $i < $length; ++$i) {
            $char = $text[$i];
            if ('(' === $char || '[' === $char || '{' === $char) {
                if (++$depth > 1) {
                    $current .= $char;
                }
                continue;
            }
            if (')' === $char || ']' === $char || '}' === $char) {
                if (0 === --$depth) {
                    $parts[] = $current;

                    return array_values(array_map(self::parseParameter(...), array_filter(array_map('trim', $parts), static fn (string $p): bool => '' !== $p)));
                }
                $current .= $char;
                continue;
            }
            if (',' === $char && 1 === $depth) {
                $parts[] = $current;
                $current = '';
                continue;
            }
            $current .= $char;
        }

        return null;
    }

    /**
     * @return array{raw: string, type: ?string}
     */
    private static function parseParameter(string $raw): array
    {
        $withoutDefault = trim(explode('=', $raw, 2)[0]);
        if (1 !== preg_match('/^(.*?)\s*(?:&|\.\.\.)?\s*\$\w+$/s', $withoutDefault, $m)) {
            return ['raw' => $raw, 'type' => null];
        }

        return ['raw' => $raw, 'type' => trim($m[1])];
    }

    private static function normaliseType(string $type): string
    {
        $members = array_map(
            static fn (string $t): string => ltrim(strrchr('\\' . $t, '\\'), '\\'),
            explode('|', ltrim($type, '?')),
        );
        sort($members);

        return implode('|', $members);
    }

    /**
     * @return array{blocks: list<array{lang: string, line: int, content: string}>, errors: list<string>}
     */
    private static function scanFences(string $text): array
    {
        $lines = preg_split('/\R/u', $text);
        self::assertNotFalse($lines, 'Documentation is not valid UTF-8.');

        $blocks = [];
        $errors = [];
        $open = null;

        foreach ($lines as $index => $line) {
            $number = $index + 1;
            if (null === $open) {
                if (1 === preg_match('/^\s*(`{3,})\s*([\w-]*)/', $line, $m)) {
                    $open = ['marker' => \strlen($m[1]), 'lang' => strtolower($m[2]), 'line' => $number + 1, 'openedAt' => $number, 'content' => []];
                }
                continue;
            }
            if (1 === preg_match('/^\s*(`{3,})\s*$/', $line, $m) && \strlen($m[1]) >= $open['marker']) {
                $blocks[] = ['lang' => $open['lang'], 'line' => $open['line'], 'content' => implode("\n", $open['content'])];
                $open = null;
                continue;
            }
            $open['content'][] = $line;
        }

        if (null !== $open) {
            $errors[] = \sprintf('%d: fenced block never closed', $open['openedAt']);
        }

        return ['blocks' => $blocks, 'errors' => $errors];
    }

    private static function lineOf(string $text, int $offset): int
    {
        return substr_count(substr($text, 0, $offset), "\n") + 1;
    }

    /**
     * @return array{docs: list<string>, website: list<string>, root: list<string>}
     */
    private static function fileGroups(): array
    {
        $root = \dirname(__DIR__, 3);

        $docs = glob($root . '/docs/*.md') ?: [];

        $website = [];
        $dir = $root . '/website/src/content/docs';
        if (is_dir($dir)) {
            $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($dir, \FilesystemIterator::SKIP_DOTS));
            foreach ($iterator as $file) {
                if ($file instanceof \SplFileInfo && \in_array($file->getExtension(), ['md', 'mdx'], true)) {
                    $website[] = $file->getPathname();
                }
            }
        }

        $rootFiles = [];
        foreach (['ARCHITECTURE.md', 'ARCHITECTURE.en.md', 'README.md', 'INTEGRATION.md'] as $name) {
            if (is_file($root . '/' . $name)) {
                $rootFiles[] = $root . '/' . $name;
            }
        }

        sort($docs);
        sort($website);

        return ['docs' => $docs, 'website' => $website, 'root' => $rootFiles];
    }

    /**
     * @return array<string, string> repository-relative path => contents
     */
    private static function allFiles(): array
    {
        $root = \dirname(__DIR__, 3) . '/';
        $files = [];
        foreach (self::fileGroups() as $group) {
            foreach ($group as $path) {
                $contents = file_get_contents($path);
                self::assertNotFalse($contents, 'Cannot read ' . $path);
                $files[str_replace($root, '', $path)] = $contents;
            }
        }

        return $files;
    }
}
