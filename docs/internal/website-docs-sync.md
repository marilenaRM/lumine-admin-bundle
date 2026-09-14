# Decision — `website/` documentation stays hand-maintained

Date: 2026-09-11

Status: accepted

## Context

`website/src/content/docs/` (16 files: 12 pages plus a 4-page `cookbook/`) is a
hand-maintained abridged copy of `docs/` (17 top-level pages). Nothing generates
one from the other, and the copy has drifted.

BKL-303 removed the phantom `security.login_route` configuration key from
`README.md`, `docs/configuration.md` and `docs/security.md`, but left `website/`
out of scope. The key survived there in five places and would have shipped to the
public site at v0.1.0. Auditing the rest of the copy against the source turned up
two further factual errors of the same family:

- `configuration.md` announced "Eight routes are generated automatically" and
  listed eight rows. `src/Routing/AdminRouteLoader.php` registers 29 named
  routes, plus dynamic page and `#[AdminAction]` routes. The eight rows it did
  list also carried a `Method` column contradicted by the loader, which
  restricts the HTTP method on far fewer routes than the table claimed.
- `fields.md` and `index.mdx` announced "14 field types". The table enumerated
  thirteen, and `src/Field/` holds thirty-nine concrete `*Field` classes
  besides the `AbstractField` base.

Every one of these is a *machine-checkable fact* that had been transcribed by
hand and then left behind when the source changed. The audit covered the
configuration keys exhaustively (only three website pages carry a
`lumine_admin:` block), plus the route table and the field inventory. It did not
re-verify every sentence of every page, so the absence of further prose-level
drift is not established. What it does show is that every error found was of the
transcribed-fact kind.

## Decision

Keep the manual copy. Do not generate `website/` from `docs/`.

## Rationale

Generation is not the cheap fix it looks like, because the two trees are not the
same document at two lengths:

1. **Abridgement is editorial, not mechanical.** There is no rule that derives
   the website's short configuration page from the long reference in `docs/`. A
   generator would either publish the full reference (changing the character of
   the site, and invalidating the sidebar hand-written in `astro.config.mjs`) or
   require per-section markers inside `docs/`, which is the same duplication in
   another form, and goes stale just as quietly.
2. **The formats differ.** Website pages carry Starlight frontmatter (`title`,
   `description`), four of them are `.mdx` using Astro components (`<Aside>`,
   `<Card>`, `<CardGrid>`, `<Steps>`) that have no equivalent in `docs/`, and
   their internal links are absolute and carry the `/lumine-admin-bundle` base
   path, where `docs/` uses relative `.md` links. Before it saves anyone a
   keystroke, a generator needs a frontmatter synthesiser, a link rewriter and a
   pass that preserves those components.
3. **It would couple release cadences.** The public site would start moving
   whenever the internal reference is refactored, for no reader benefit.
4. **A cheaper guard covers the same ground.** What generation would really buy
   here is fact consistency, and facts are testable directly.

The root cause is not duplication as such, but duplication of facts left
unguarded. Prose can safely exist in two places; a configuration key name, a
route table or a type count cannot.

## Consequences

1. **The configuration keys are now guarded mechanically.**
   `tests/Unit/Infra/DocumentedConfigKeysTest.php` collects every
   `lumine_admin.*` key documented in `README.md`, `docs/*.md` and
   `website/src/content/docs/**`, and asserts each one exists as a node in
   `LumineAdmin\LumineAdminBundle::configure()`. A second test asserts the
   inverse, so a node added to the tree and documented nowhere also fails.

   It builds the tree through `Symfony\Component\Config\Definition\Configuration`,
   the helper Symfony itself uses to turn `configure()` into a node tree, so it
   never parses the bundle class as text. `docs/internal/` is out of scope on
   purpose: it holds frozen backlogs and research notes quoting keys that never
   shipped. This repository already guards non-code invariants this way — see
   `tests/Unit/Infra/DockerComposePortTest.php` and
   `tests/js/backlog_anchors.test.js`.

2. **The route table is now guarded mechanically, in both copies.**
   `tests/Unit/Infra/DocumentedRoutesTest.php` instantiates `AdminRouteLoader`
   directly, with both optional registries left `null` to exclude the dynamic
   page and `#[AdminAction]` routes, and confronts the resulting
   `RouteCollection` against the four-column table in both
   `docs/configuration.md` and `website/src/content/docs/configuration.md`, on
   name, path and HTTP method — in both directions, so a row with no matching
   route and a route with no matching row both fail. The table's `ANY` and
   `GET/POST` spellings are asserted as a contract, not normalised away: the
   documentation already states the `ANY` convention in prose, so freezing it
   is the point. The `Action` column stays free prose, outside the assertion.

   What the two guards together do **not** cover: the field inventory, the
   free-prose `Action` column of the route table, and every other fact
   transcribed into prose — including the `Default` and `Type` columns of the
   configuration table, since `DocumentedConfigKeysTest` asserts that a
   documented key *exists as a node*, nothing about its declared default or
   type. Change a default in `configure()` and the suite stays green while both
   copies keep printing the old value. Those stay manual.

3. **Do not write counts into prose.** "Eight routes", "14 field types" and
   their kin buy the reader nothing and age badly, since the table below them
   already carries the truth. Prefer "Routes are generated automatically from
   `route_prefix`" over any number. This mirrors the existing rule against
   pinning version numbers in prose.

The guard in (1) catches a renamed or removed key, but it cannot tell you the
surrounding sentence is still true: `login_route` was wrong in its description
as much as in its name. Treat any change to `configure()` as also touching
`README.md`, `docs/configuration.md`, `docs/security.md` and the matching
`website/` pages.
