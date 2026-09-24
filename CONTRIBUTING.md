# Contributing

## Requirements

- Docker 24+ and Docker Compose v2
- Git

No local PHP installation needed — everything runs in Docker.

## Setup

```bash
git clone https://github.com/marilenaRM/lumine-admin-bundle.git
cd lumine-admin-bundle
make install
```

`make install` builds the Docker image, installs Composer dependencies and
downloads the importmap assets for the **self-contained test application** under
`tests/Application/` — the bundle's suite runs without any external app. Looking
for the running showcase (dashboards, CRUD, demo data)? It lives in the companion
[demo application](https://github.com/marilenaRM/lumine-admin-app).

The `php` container runs under your own UID/GID, exported by the Makefile as
`HOST_UID`/`HOST_GID`, so every file it writes in the checkout (`vendor/`,
caches, test artifacts) belongs to you, not root. If you start the stack
without `make` (e.g. `docker compose up`), export `HOST_UID` and `HOST_GID`
yourself first — otherwise the fallback `1000:1000` applies.

### Migrating a checkout created before BKL-325

A checkout or worktree whose `php` container previously ran as root needs a
one-off cleanup:

1. `docker compose down -v` — removes the root-owned `composer_cache` volume
   (it also drops the test database volume, which `make install` / `make
   test` recreate). This step only removes it: step 4's `make install`
   rebuilds the image and is what recreates it, writable, from the image's
   new `/composer` directory. Starting the stack afterwards with a plain
   `docker compose up` instead of `make install`/`make up` would reuse the
   old image and its stale root-owned `composer_cache` content.
2. Hand root-owned files back to yourself without `sudo`:
   `docker run --rm -v "$PWD":/w alpine:3 chown -R "$(id -u):$(id -g)" /w`.
   This covers every root-owned path a checkout can have accumulated —
   `vendor/`, `var/`, build caches, uploaded files under
   `tests/Application/public/uploads/images/`, even a tracked file re-saved
   by a tool that ran as root — not just the few directories a hand-picked
   `rm -rf` would name.
3. Restore the mode the old `chmod -R 0777` changed on the tracked file:
   `chmod 644 tests/Application/public/uploads/images/.gitkeep`.
4. `make install`.

Every existing git worktree of this repository needs steps 2-3 too.

## Running validation

```bash
./bin/agent-check
```

This is the canonical local gate. It runs Composer validation, PHPStan, PHPUnit,
Symfony container/Twig/YAML lints through Docker.

For a faster test-only pass:

```bash
make test
```

Tests require PostgreSQL — use Docker, not a local install.

## Running JS tests

Stimulus controllers are tested with [Vitest](https://vitest.dev/) + JSDOM.
No browser is required — tests run entirely on the host machine.

**Prerequisites**: Node 18+ and npm available on the host.

```bash
# Install devDependencies once:
npm install

# Run the Vitest suite:
./bin/test-js
```

The test suite lives in `tests/js/`. `bin/agent-check` calls `bin/test-js` automatically and skips the step gracefully if `npm` is not installed.

## Running the version matrix

`make install` / `make test` exercise a single environment: the PHP version
pinned in `docker/php/Dockerfile`, with the newest Symfony and Doctrine releases
that `composer.json` allows — which can be newer than any row of the matrix
below, so a green `make test` does not mean a green matrix. The supported
combinations of PHP, Symfony and Doctrine ORM are covered by a
[Dagger](https://dagger.io/) module, which runs the exact same pipeline locally
and in CI — including a throwaway PostgreSQL service bound as `db`, so
`phpunit.xml.dist` needs no rewriting.

**Prerequisites**: the `dagger` CLI on the host (Docker is already required).

```bash
# One cell of the matrix (defaults: PHP 8.4 / Symfony 7.3 / ORM 3):
make dagger-test

# A specific cell:
make dagger-test PHP_VERSION=8.3 SYMFONY_VERSION='6.4.*' DOCTRINE_ORM='^2.17' DOCTRINE_BUNDLE='^2.11'

# The whole matrix (long):
make dagger-matrix

# Interactive shell inside a prepared cell, database included:
make dagger-shell PHP_VERSION=8.3
```

The matrix itself lives in [`.dagger/src/matrix-versions.json`](.dagger/src/matrix-versions.json)
and is the single source of truth: the CI workflow reads that file to build its
job matrix, so adding a combination is a one-file change. Rows flagged
`"allow-failure": true` do not fail the build; there are none today.

The Symfony 8.0 rows pin `doctrine/orm` below 3.6.8 on purpose. Symfony 8.0's
doctrine-bridge schema listeners call `GenerateSchemaEventArgs::setSchema()`
behind a `method_exists()` guard, but ORM 3.6.8 defines that method to throw
unless `doctrine/dbal` provides the `Schema::edit()` API — released in dbal 4.5,
which does not exist yet. The guard therefore passes and `doctrine:schema:create`
dies. ORM 3.6.7 has no `setSchema()` at all, so the guard correctly skips it.
Drop the cap once dbal 4.5 ships. The Symfony 8.1 row carries no cap: 8.1's
listeners also check that `Schema::edit()` exists before calling `setSchema()`.

Other functions: `dagger call test phpstan`, `dagger call test validate-composer`,
`dagger call test versions`, `dagger call vitest`. `make dagger-functions` lists
them all.

## Adding a feature

1. Create a branch: `git checkout -b feat/my-feature`
2. Write tests first (functional in `tests/Functional/`, unit in `tests/Unit/`)
3. Implement in `src/`
4. Run `./bin/agent-check`
5. Open a pull request

## Coding standards

- PHP 8.3+, `declare(strict_types=1)`, PSR-12
- `readonly` properties where possible
- No over-engineering: YAGNI, KISS, SOLID
- No comments unless the *why* is non-obvious
- Bundle patterns: `AbstractBundle`, YAML routes, `registerForAutoconfiguration`, tagged services

## Factory method convention

All builder/value-object classes expose a static factory. The canonical name is `make()`.

| Pattern | When to use |
|---|---|
| `make(string $name)` | Standard factory — name only. Used by `AbstractField`, `AbstractFilter`, `AbstractEntry`, `StatsCard`, `PieChart`, `LineChart`, `BarChart`, `DashboardFilter`, and all collection types. |
| `forEnum(string $name, string $enumClass)` | `EnumField` only — the enum class is a **required** construction parameter, so a plain `make()` would leave the field in an invalid state. |
| `forEntity(string $name, string $entityClass)` | `RelationField` only — same reason as `forEnum()`: the entity class is mandatory at construction time. |
| `forType(string $name, string $entryType)` | `CollectionField` and `RepeaterField` — the entry form type is mandatory at construction time. |

`new()` previously served as the `make()` equivalent on `AbstractField`, `AbstractFilter`, `AbstractEntry`, and the dashboard widget/filter classes. It is now **deprecated** and will emit an `E_USER_DEPRECATED` notice. Migrate call sites to `make()`.

When adding a new builder class:
- Prefer `make()` as the factory name.
- Use a domain-specific name (`forFoo()`) **only** when mandatory parameters make a plain `make()` impossible or misleading.

## Translations

Translation files live in `translations/LumineAdminBundle.<locale>.yaml`. `en` is
the reference locale: every other file must expose the exact same key set
(enforced by `tests/Unit/Translation/LocaleParityTest.php`, which globs
`translations/LumineAdminBundle.*.yaml` — new locale files are picked up
automatically, no test changes needed).

| Locale | Origin |
|---|---|
| `en`, `fr` | Native / reviewed |
| `de`, `es`, `it`, `pt`, `nl`, `pl` | Machine-translated, reviewed for UI fit |
| `ar`, `cs`, `da`, `el`, `fi`, `hu`, `ja`, `ko`, `ru`, `tr`, `uk`, `zh_CN` | Machine-translated, **not** reviewed by a native speaker |

Machine-translated locales are a starting point, not a guarantee of natural
phrasing. **Native speakers are welcome to open a PR improving any of the
locales listed as unreviewed above** — no need to translate from scratch,
just fix wording that reads awkwardly.

When adding a new locale:

1. Copy `translations/LumineAdminBundle.en.yaml` and translate every value.
   Keep the exact same key set — `LocaleParityTest` fails on any missing or
   extra key, and on any empty value.
2. Use double-quoted YAML strings for any value containing an apostrophe or
   other character that would otherwise need escaping (single-quote is the
   file's default convention; double-quote only when required).
3. If the locale is right-to-left (e.g. Arabic, Hebrew), confirm it's listed
   in `lumine_admin.rtl_locales` (see `src/LumineAdminBundle.php`) — the base
   layout uses this list to set `dir="rtl"` on `<html>`.
4. Run `./bin/agent-check` — `LocaleParityTest` and `lint:yaml` will catch key
   drift and syntax errors.

## Modifying templates

The bundle ships Twig templates carrying Tailwind v4 utility classes, but it
never ships or builds CSS: compilation happens in the consuming application,
which scans the bundle templates through its own `@source` rules (see
[docs/assets.md](docs/assets.md)). There is nothing to recompile here after a
template change — run `./bin/agent-check`, which lints `templates/`.

One consequence when editing a template: only use complete class names. A class
assembled at runtime (`text-{{ color }}-500`) is invisible to Tailwind's source
scan and will never be generated in the host application — map the dynamic value
to a full class name in PHP instead.

## Project structure

```
src/           Bundle PHP source
templates/     Twig templates
assets/        Stimulus controllers (chart_controller.js)
translations/  YAML, one file per locale (see "Translations" above)
config/        services.yaml, routes.yaml
recipe/        Symfony Flex recipe
tests/
├── Functional/    WebTestCase — full HTTP tests
├── Component/     LiveComponent tests
├── Unit/          Field, Action, Resource, Maker unit tests
├── Fixtures/      Test resources and Doctrine entities
├── Application/   Self-contained Symfony test app (kernel, entities, config)
└── js/            Vitest unit tests for Stimulus controllers
docs/          Field and configuration reference
examples/      Annotated usage examples
website/       Astro documentation site
```

## Issue templates

Use GitHub Issues for:
- **Bug reports** — include PHP version, Symfony version, and a minimal reproduction
- **Feature requests** — describe the use case, not just the solution

## License

By contributing you agree that your contributions will be licensed under the MIT License.
