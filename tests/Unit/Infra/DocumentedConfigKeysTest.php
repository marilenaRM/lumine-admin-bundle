<?php

declare(strict_types=1);

namespace LumineAdmin\Tests\Unit\Infra;

use LumineAdmin\LumineAdminBundle;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Config\Definition\ArrayNode;
use Symfony\Component\Config\Definition\Configuration;
use Symfony\Component\Config\Definition\NodeInterface;
use Symfony\Component\Yaml\Exception\ParseException;
use Symfony\Component\Yaml\Yaml;

/**
 * Guards the documented `lumine_admin` configuration against the tree the
 * bundle actually declares in `LumineAdminBundle::configure()`.
 *
 * The documentation lives in two hand-maintained places — `README.md` plus
 * `docs/`, and the abridged copy under `website/src/content/docs/` that feeds
 * the public site. Nothing generates one from the other, so a key can be
 * renamed in the tree and survive in prose indefinitely. That is not
 * hypothetical: `security.login_route` was documented without ever existing in
 * the tree, and removing it from `README.md` and `docs/` left all five of its
 * remaining occurrences alive under `website/`, one release short of shipping
 * to the public site.
 *
 * The reasoning behind keeping the two trees separate, rather than generating
 * the website from `docs/`, is recorded in `docs/internal/website-docs-sync.md`.
 *
 * The tree is built through `Configuration`, the same helper Symfony itself
 * uses to turn `configure()` into a node tree, so this test never parses the
 * bundle class as text and cannot drift from how the container reads it.
 */
final class DocumentedConfigKeysTest extends TestCase
{
    /**
     * A key that appears in a documented `lumine_admin:` block but nowhere in
     * the tree is a phantom: readers copy it into `config/packages/`, where it
     * is silently ignored at best and a configuration error at worst.
     */
    public function testEveryDocumentedKeyExistsInTheConfigTree(): void
    {
        $declared = self::declaredConfigPaths();
        $phantoms = [];

        foreach (self::documentedConfigPaths() as $path => $sources) {
            if (!\in_array($path, $declared, true)) {
                $phantoms[] = \sprintf('  - "%s" documented in %s', $path, implode(', ', $sources));
            }
        }

        self::assertSame(
            [],
            $phantoms,
            \sprintf(
                "The following configuration keys are documented but absent from LumineAdminBundle::configure():\n%s\n"
                ."Either add the node to the configuration tree, or remove the key from the documentation. "
                ."Remember that `website/src/content/docs/` is a separate hand-maintained copy: fixing only `docs/` leaves the public site wrong.",
                implode("\n", $phantoms),
            ),
        );
    }

    /**
     * The inverse leak: a node added to the tree and documented nowhere. This
     * one is silent rather than misleading — the feature simply stays
     * undiscoverable — so it is the easier of the two to let slide.
     */
    public function testEveryConfigTreeNodeIsDocumentedSomewhere(): void
    {
        $documented = array_keys(self::documentedConfigPaths());
        $undocumented = [];

        foreach (self::declaredConfigPaths() as $path) {
            if (!\in_array($path, $documented, true)) {
                $undocumented[] = '  - ' . $path;
            }
        }

        self::assertSame(
            [],
            $undocumented,
            \sprintf(
                "The following configuration nodes exist in LumineAdminBundle::configure() but appear in no documented `lumine_admin:` block:\n%s\n"
                .'Document them in `docs/configuration.md`, and mirror the change in `website/src/content/docs/configuration.md`.',
                implode("\n", $undocumented),
            ),
        );
    }

    /**
     * Dotted paths of every node declared by the bundle, e.g. `title`,
     * `security.logout_route`. Prototyped list nodes such as `locales` are
     * leaves: their entries are values, not named configuration keys.
     *
     * @return list<string>
     */
    private static function declaredConfigPaths(): array
    {
        $tree = (new Configuration(new LumineAdminBundle(), null, 'lumine_admin'))
            ->getConfigTreeBuilder()
            ->buildTree();

        $paths = [];
        self::collectNodePaths($tree, '', $paths);

        self::assertNotEmpty($paths, 'Extracted an empty configuration tree — the extraction itself is broken, not the documentation.');

        return $paths;
    }

    /**
     * @param list<string> $paths
     */
    private static function collectNodePaths(NodeInterface $node, string $prefix, array &$paths): void
    {
        if (!$node instanceof ArrayNode) {
            return;
        }

        foreach ($node->getChildren() as $name => $child) {
            $path = '' === $prefix ? (string) $name : $prefix . '.' . $name;
            $paths[] = $path;
            self::collectNodePaths($child, $path, $paths);
        }
    }

    /**
     * Every `lumine_admin.*` path documented in a fenced YAML block, mapped to
     * the files it appears in so a failure names them.
     *
     * @return array<string, list<string>>
     */
    private static function documentedConfigPaths(): array
    {
        $found = [];
        $unparsable = [];

        foreach (self::documentationFiles() as $relativePath => $absolutePath) {
            foreach (self::yamlBlocks((string) file_get_contents($absolutePath)) as $block) {
                if (!str_contains($block, 'lumine_admin:')) {
                    continue;
                }

                try {
                    $parsed = Yaml::parse(self::dedent($block));
                } catch (ParseException $exception) {
                    $unparsable[] = \sprintf('  - %s: %s', $relativePath, $exception->getMessage());

                    continue;
                }

                if (!\is_array($parsed) || !\is_array($parsed['lumine_admin'] ?? null)) {
                    continue;
                }

                $config = $parsed['lumine_admin'];

                // `config/routes/lumine_admin.yaml` imports the bundle's route
                // file with a `resource` key. That is routing configuration,
                // not a `lumine_admin` node, and the two blocks are
                // indistinguishable once the surrounding prose is stripped.
                if (['resource'] === array_keys($config)) {
                    continue;
                }

                foreach (self::flatten($config) as $path) {
                    $found[$path][$relativePath] = true;
                }
            }
        }

        // A block that stops parsing is a block that stops being guarded, so
        // failing here is deliberate: silence would look exactly like success.
        self::assertSame(
            [],
            $unparsable,
            \sprintf("Some documented YAML blocks could not be parsed, so their keys went unchecked:\n%s", implode("\n", $unparsable)),
        );

        $documented = [];
        foreach ($found as $path => $sources) {
            $documented[$path] = array_keys($sources);
        }

        return $documented;
    }

    /**
     * `README.md`, the public reference under `docs/`, and the abridged website
     * copy. `docs/internal/` is skipped on purpose: it holds frozen backlogs
     * and research notes that quote keys which never shipped, or no longer
     * exist, and rewriting history to satisfy a test would be the wrong fix.
     *
     * @return array<string, string> relative path => absolute path
     */
    private static function documentationFiles(): array
    {
        $root = \dirname(__DIR__, 3);

        $files = [];
        foreach (['README.md'] as $name) {
            $files[$name] = $root . '/' . $name;
        }

        foreach ((array) glob($root . '/docs/*.md') as $path) {
            $files['docs/' . basename((string) $path)] = (string) $path;
        }

        $websiteRoot = $root . '/website/src/content/docs';
        $websiteFiles = [];
        foreach (['/*.md', '/*.mdx', '/*/*.md', '/*/*.mdx'] as $pattern) {
            foreach ((array) glob($websiteRoot . $pattern) as $path) {
                $websiteFiles[ltrim(str_replace($root, '', (string) $path), '/')] = (string) $path;
            }
        }

        self::assertNotEmpty(
            $websiteFiles,
            'Found no page under website/src/content/docs/: the website copy is absent (a Dagger upload once excluded it), so none of its keys would be checked.',
        );

        $files += $websiteFiles;

        foreach ($files as $relativePath => $absolutePath) {
            self::assertFileExists($absolutePath, \sprintf('Expected documentation file "%s" to exist.', $relativePath));
        }

        return $files;
    }

    /**
     * @return list<string>
     */
    private static function yamlBlocks(string $markdown): array
    {
        preg_match_all('/^[ \t]*```ya?ml\R(.*?)^[ \t]*```/ms', $markdown, $matches);

        return $matches[1];
    }

    /**
     * Website pages nest YAML blocks inside numbered lists, which indents every
     * line and makes the block invalid YAML on its own.
     */
    private static function dedent(string $block): string
    {
        $lines = preg_split('/\R/u', rtrim($block)) ?: [];

        $indent = null;
        foreach ($lines as $line) {
            if ('' === trim($line)) {
                continue;
            }

            $width = \strlen($line) - \strlen(ltrim($line));
            $indent = null === $indent ? $width : min($indent, $width);
        }

        if (null === $indent || 0 === $indent) {
            return implode("\n", $lines);
        }

        return implode("\n", array_map(
            static fn (string $line): string => '' === trim($line) ? '' : substr($line, $indent),
            $lines,
        ));
    }

    /**
     * Turns a parsed `lumine_admin` mapping into dotted paths. A list value is
     * a leaf — `locales: ['en', 'fr']` documents the `locales` node, not a node
     * called `en`.
     *
     * @param array<mixed> $config
     *
     * @return list<string>
     */
    private static function flatten(array $config, string $prefix = ''): array
    {
        $paths = [];

        foreach ($config as $key => $value) {
            if (!\is_string($key)) {
                continue;
            }

            $path = '' === $prefix ? $key : $prefix . '.' . $key;
            $paths[] = $path;

            if (\is_array($value) && [] !== $value && !array_is_list($value)) {
                $paths = [...$paths, ...self::flatten($value, $path)];
            }
        }

        return $paths;
    }
}
