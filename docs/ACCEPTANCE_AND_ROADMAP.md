# Roadmap & Acceptance Gates

**Canonical task-by-task plan:** [EXECUTION_PLAN.md](EXECUTION_PLAN.md).  
**Decision blockers:** [DECISION_REGISTER.md](DECISION_REGISTER.md).  
**Quality gate:** [DEFINITION_OF_DONE.md](DEFINITION_OF_DONE.md).

## Milestones
| Milestone | Deliverable | Gate |
|---|---|---|
| R0 Governance | Public GitHub repo, decisions, task protocol, issue/PR templates | Docs consistent; no secrets; links verified |
| R1 Core | Laravel + Filament CRUD, repository listing/detail, search/filter | App tested locally, fixtures and permission tests |
| R2 Data Sync | GitHub adapter + per-repo independent queued sync | Dedup, rename, rate-limit/retry, cached fallback |
| R3 Content/SEO | Curated topics, YouTube refs, canonical/sitemap, analytics | Public content and indexing/track behavior tested |
| R4 Community | Independent Flarum + topic mapping + moderation | Forum outage does not break directory; no DB coupling |
| R5 Reliability | CI, staging, contract tests, backup/restore, upgrade rehearsal | Evidence for recovery & independent release |

## MVP test scenarios
- Duplicate GitHub URL / repository renamed → one stable mapping.
- GitHub sync after editorial change → Vietnamese editorial content remains unchanged.
- GitHub API unreachable → directory and cached metadata remain usable.
- Concurrent/retried forum topic creation → no duplicate public topics or mapping after reconciliation.
- Turn off YouTube/GitHub integration → core pages still work; retained data not deleted.
- Forum offline → repository browse/search/detail works.
- Untrusted submissions → validation, moderation, rate limiting and no automatic publication.
- Permission tests for relevant admin/editor/member actions.
- Backup/restore Core and Forum independently; mapping integrity checked.

## Evidence and change control
Each finished task must link to commit/PR, environment and versions, test commands with PASS/FAIL/NOT RUN status, risks/limitations, rollback impact. A design document is not proof of working code. Do not infer completion from roadmap status.

Stack change only after comparative POC and approved ADR, not because an assistant prefers another framework.
