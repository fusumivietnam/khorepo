# Operations Runbook — Minimum Safe Operations
**Execution status:** NOT RUN; requires host info and authorization. This is a runbook, not claim of deployment.

## Preflight
1. Record local/staging/prod URLs, host runtime, PHP/extensions, Composer, DB version, web docroot, SSL, queue execution model and scheduled tasks; never copy secrets into report.
2. Verify Laravel and Flarum **exact release requirements** from their official docs before dependency install. Confirm extension compatibility.
3. Validate database credentials separate; no cross-DB grants; permissions least privilege.
4. Confirm current backup + off-host copy + tested restore in isolated environment before risky migrations.

## Deployment per application
- Core and Flarum have separate Composer locks, deployment paths, env, build steps, migrations, releases and health checks.
- Run read-only preflight, maintenance strategy, backup, install locked dependencies, migrate only approved application schema, clear/warm cache, restart *that app's* workers, run smoke tests, monitor logs and errors.
- Avoid copying `vendor/` between apps, and never share their session stores inadvertently.
- Do not run destructive commands on live data. Database rollback needs a tested plan; old code alone may not revert schema/data changes.

## Scheduled jobs
- GitHub provider jobs keyed by repo/provider/type; paced schedule, token bucket/rate limit, ETag, retry/backoff, dead-letter or failed-jobs review.
- Separate queues or named job groups for metadata vs outbound integration when needed; limit retries and worker runtime.
- Shared hosting cron-based short-lived queue runs require concurrency lock and resource limits; persistent workers may require VPS.

## Degradation/incident matrix
| Outage | Expected behavior | Operator action |
|---|---|---|
| GitHub API | Browse cached metadata/editorial | Pause sync, inspect quota, retry later |
| Flarum | Repo discovery stays up; discussion link can show stale timestamp | Check forum health; avoid repeated topic creation |
| YouTube | Repo page renders without player | Disable embed temporarily |
| Turnstile | Submission protected by fallback rate limit/moderation | Enable alternate abuse control; do not silently fail-open |
| Web Analytics / GSC | Public pages remain usable | Provider console / tracking audit |
| UptimeRobot | Monitoring alerts unavailable, site may still work | Check site directly; provider dashboard |
| Email transport | Queue holds/retries, signup/recovery may be degraded | Switch configured transport safely |
| R2 (OFF) | Local storage continues | No action |
| Core DB or shared host | Core may fail | Restore/host incident procedure |

## Backup/restore acceptance
- Define RPO/RTO after first usable deployment; retain encrypted backups separately from runtime.
- Backup core DB + uploads + Flarum DB + forum uploads + encrypted env/secret recovery plan (securely, not in Git).
- Verify restore of both apps *individually* and integrated mapping consistency.
- Test recovery when one provider is unavailable.

## Upgrade gates
- Snapshot and version inventory; package/plugin compatibility; security advisory review; staging migration; contract tests; backup/restore proof; manual go/no-go; monitor after deploy.

## R1-01 — primary runtime transition (2027-01-01)

**Owner-selected primary stack:** PHP **8.6.x**, MariaDB **12.3.x LTS**, Laravel **13.x**, Filament **5.x**. [Primary CI on PHP 8.6 / MariaDB 12.3](https://github.com/fusumivietnam/khorepo/actions/runs/53147065004) passed. CI runs in isolated containers, **not** the user's WSL installation.

### Safe WSL procedure

1. Sync the repository using `git pull --ff-only`. Run read-only `bash scripts/preflight-primary-runtime.sh`; record installed PHP version, DB server version and APT candidates without exposing credentials.
2. Inspect existing APT repository sources. Ubuntu 26.04's default packages may not supply PHP 8.6/MariaDB 12.3: verify a trusted distribution/source for each package and the correct Ubuntu codename; **do not** blindly use 24.04 packages or a third-party PPA. PHP 8.6 installation may be side-by-side with 8.5 via versioned packages.
3. Before **any MariaDB major upgrade**, export the existing local `khorepo` schema and any other local DBs requiring preservation, verify a readable backup, save the original server configuration, and test restore in a separate environment. Refer to the official [MariaDB 11.8 → 12.3 upgrade guide](https://mariadb.com/docs/server/server-management/install-and-upgrade-mariadb/upgrading/upgrading-from-to-specific-versions/upgrading-from-mariadb-11-8-to-mariadb-12-3). Follow its package and `mariadb-upgrade` procedures *only after* the backup gate.
4. Install/activate PHP 8.6 CLI and required extensions, confirm `php -v`, `php -m`, and `composer --version`. Avoid switching PHP-FPM or any live web server until its deployment is intentionally configured.
5. After server upgrade, verify `SELECT VERSION()` returns 12.3.x, confirm `khorepo_app` grants and `khorepo`/isolated `khorepo_test` schemas, and run `php artisan migrate:status` and `php artisan test`. Do **not** run `migrate:fresh` on the main local DB.
6. Once local PHP is really 8.6, edit the PHP constraint in `composer.json` from `^8.3` to `^8.6`, then run `composer update --lock --no-interaction` to regenerate lock metadata using Composer (do not hand-edit `content-hash`). Verify `composer validate`, `composer install` and PHPUnit on the verified PHP 8.6/MariaDB 12.3 stack; commit `composer.json` and `composer.lock` together.
7. Confirm main GitHub Actions remains PASS; only then mark R1-01 runtime transition complete. This does **not** imply production deployment or completion of R1-02 features.

**Abort rules:** If compatible packages cannot be located for Ubuntu 26.04, the database backup cannot be verified, or an upgrade proposes unexpected removal/replacement of dependent packages, stop and review. No destructive migration or unattended installation is authorized by this runbook.
