# R1-02 — Repository catalog schema v1

**Status:** implemented on GitHub; acceptance requires PHP 8.6 / MariaDB 12.3 CI PASS. **Owner:** Laravel Core, never the Flarum database.

## Tables and ownership

| Table | Owner / use | Key invariant |
| --- | --- | --- |
| `repositories` | Local canonical profile and publication state | internal `id` stable; `(source_provider, github_id)` unique; mutable owner/name |
| `repository_source_metadata` | Provider-only snapshot | `(repository_id, provider)` unique; JSON payload, independent timestamps |
| `repository_contents` | Editorial text, language, review | `(repository_id, locale)` unique; revision, editor ownership |
| `categories`, `tags` | Curated taxonomy | stable unique slugs |
| `category_repository`, `repository_tag` | Many-to-many taxonomy membership | composite primary keys, no duplicate membership |
| `integration_sync_states` | Per-repo/provider/type sync | unique `(repository_id, provider, sync_type)`; status distinct from publication |

### Constraints

- `github_id` is an unsigned 64-bit GitHub repository ID, **not** `owner/name`; a rename/transfer updates mutable fields without changing the mapping. `NULL` allows manually curated entries; each non-null provider mapping is unique.
- `publication_status` belongs only to `repositories` (default `draft`); `review_status` belongs only to editorial contents. Provider `status` belongs only to `integration_sync_states` (default `pending`). No external metadata may update these editorial fields.
- `raw_json` stores a provider snapshot, not the editorial source of truth; `retrieved_at` reflects freshness, `pushed_at` belongs to source.
- Per-content `revision` is a seed for future audited editorial workflows; revision history / audit policy belongs to R1-03/R1-05, not implemented in R1-02.
- Table-level foreign keys apply only inside the Core database. Child tables cascade when a repository is deleted; deleting an editor leaves content and clears `editor_id`. Production deletion/retention policy needs separate approval.
- Slugs and provider values are application-validated in R1-03. MariaDB indexes and unique constraints guard identity independently of UI validation.
- R1-02 does **not** create outbound integrations, API sync jobs, Flarum tables, public UI, or production migrations.

## Fixtures and tests

Synthetic fixtures are **opt-in only**; no real GitHub data and no changes to default `DatabaseSeeder`:

```bash
php artisan db:seed --class=RepositoryFixtureSeeder
```

With `phpunit.xml` configured for the isolated `khorepo_test` database, `tests/Feature/RepositorySchemaTest.php` uses `RefreshDatabase` and verifies schema, JSON payload casting, stable provider identity on rename, duplicate ID rejection, editorial/source separation, independent sync failure, taxonomy uniqueness and fixture idempotency.

Run on PHP 8.6 + MariaDB 12.3:

```bash
php artisan migrate --force     # only on disposable/development Core DB
php artisan test
composer audit --locked
```

**Migration rollback:** `down()` drops child tables before parent tables; rollback of these new tables **destroys their records**, so no production rollback should be attempted without backup and approved plan. CI tests use an isolated database, not the live `khorepo` database.
