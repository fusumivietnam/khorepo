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
