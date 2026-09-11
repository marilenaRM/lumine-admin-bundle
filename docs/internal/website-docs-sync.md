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

Two follow-ups, neither of which is implemented by the change that records this
decision:

1. **Guard the configuration keys mechanically.** Add a test that collects every
   `lumine_admin.*` key documented in `README.md`, `docs/**` and
   `website/src/content/docs/**`, and asserts each one exists as a node in
   `LumineAdmin\LumineAdminBundle::configure()` — plus the inverse for the
   blocks that claim to be exhaustive. The natural home is PHP
   (`tests/Unit/Infra/`), because a PHP test can build the real tree through
   `DefinitionConfigurator` instead of regex-parsing the bundle class. This
   repository already guards non-code invariants this way — see
   `tests/Unit/Infra/DockerComposePortTest.php` and
   `tests/js/backlog_anchors.test.js`.

2. **Do not write counts into prose.** "Eight routes", "14 field types" and
   their kin buy the reader nothing and age badly, since the table below them
   already carries the truth. Prefer "Routes are generated automatically from
   `route_prefix`" over any number. This mirrors the existing rule against
   pinning version numbers in prose.

Until the guard in (1) exists, treat any change to `configure()` as also
touching `README.md`, `docs/configuration.md`, `docs/security.md` and the
matching `website/` pages.
