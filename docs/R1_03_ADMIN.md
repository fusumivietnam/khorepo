# R1-03 — Filament administration and publication policy

**Implementation target:** PHP 8.6, Laravel 13, Filament 5, MariaDB 12.3. **Core database only**; no access to Flarum tables. **No production deployment.**

## Role model and panel security

`users.role` is one of `contributor` (database default), `editor`, or `admin`. New/existing users default to `contributor` and cannot access the Filament `/admin` panel, including in `local`. The `FilamentUser::canAccessPanel()` check is role-based; the panel enables login and strict Laravel policy authorization. No public registration is enabled.

| Operation | Contributor | Editor | Admin |
| --- | --- | --- | --- |
| Access /admin | Denied | Allowed | Allowed |
| View/create/update repository | Denied | Allowed | Allowed |
| Publish/archive repository | Denied | Denied | Allowed |
| Delete repository | Denied | Denied | Allowed |
| View/create/update editorial Vietnamese text | Denied | Allowed | Allowed |
| Approve/reject editorial revision | Denied | Denied | Allowed |
| Delete editorial record | Denied | Denied | Allowed |
| View taxonomy | Denied | Allowed | Allowed |
| Create/edit/delete categories and tags | Denied | Denied | Allowed |

Role assignment is **manual and operator-controlled**, not automatically granted to any existing user, sample user, email domain, or public request. Before using the panel on local development, create an account via a trusted local management workflow (e.g. Tinker) and explicitly set its `role` to `admin` or `editor` after verifying identity. Do not commit shared passwords or deploy this as a self-service role elevation API.

## Editorial safeguards

- Repository `publication_status` values: `draft`, `in_review`, `published`, `archived`. Only admins see the publication control; an editor-created repository is forced to `draft` server-side.
- An editor editing a **published** repository returns the publication status to `in_review`, never silently changes the public record without review.
- Content `review_status` values: `draft`, `in_review`, `approved`, `rejected`. An editor-created content record is `draft`; edits to approved content change the review state to `in_review`. Admins may approve.
- Content `revision` increases on each edit (current revision counter only; no immutable history/audit trail in this phase). The last editor ID is recorded.
- GitHub source metadata is not part of editable content forms. Automatic GitHub synchronization is not part of R1-03.
- Server-side checks strip editor-supplied publication/review status; Filament forms hide these fields from editors. Explicit policies prevent editor delete and taxonomy mutation.
- Forms constrain required names, URL shape, slugs and uniqueness; MariaDB retains unique provider-ID and taxonomy constraints from R1-02.
- Avoid declaring R1-03 production-ready without role provision, session/cookie hardening, editorial audit trail and operational smoke checks.

## Test acceptance

`tests/Feature/FilamentAdministrationTest.php` verifies panel access, model authorization, editor/admin create/edit/publish, invalid slugs, duplicate slugs, editor cannot mutate taxonomy, draft/approval and re-review transitions. `php artisan test` runs on the isolated `khorepo_test` database. GitHub CI includes Composer audit, migrations and tests on PHP 8.6 / MariaDB 12.3.

Local schema update (no destructive reset):

```bash
cd ~/projects/khorepo
git pull --ff-only
php artisan migrate --force
php artisan test
```

**Out of scope:** unrestricted public login, user invitations, activity log, Flarum single sign-on, review notifications, GitHub webhooks, and deployment.
