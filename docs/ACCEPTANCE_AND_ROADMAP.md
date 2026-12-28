# Roadmap & Acceptance Gates

## Milestones
| Milestone | Deliverable | Gate |
|---|---|---|
| R0 Governance | This baseline, public GitHub repo, decision register | Versioned docs; conflicts removed; no secrets |
| R1 Core | Laravel + Filament CRUD, repository listing/detail, search/filter | Works locally with fixtures; test logs |
| R2 Data Sync | GitHub adapter + independent queue sync | Duplicate prevention; rate limit/retry; API failure doesn't block browsing |
| R3 Content/SEO | Curated topic, YouTube links, canonical/sitemap, analytics | Public page and indexing behavior tested |
| R4 Community | Flarum independent deploy, repo-to-topic mapping, moderation | Forum outage doesn't break directory; no cross-DB access |
| R5 Reliability | Contract tests, backup+restore, staging, monitoring | Documented reproducible recovery and upgrade |

## MVP tests
- Submit duplicate GitHub URL and changed owner/name → no second repo; mapping maintained.
- Edit Vietnamese description then sync → editorial data unchanged.
- Sync fails, page and search work with last good snapshot and timestamp.
- Two workers race to create a topic → at most one mapping / no duplicate topic after reconciliation.
- Disable YouTube embed → page still readable, video references retained.
- Disable GitHub connector → no *new* sync jobs; existing job checks toggle before side effect.
- Flarum offline → main directory still serves, including repo detail.
- Malicious submission → validation, rate limit, review queue; no direct publish.
- Basic permission checks across owner/admin/editor/moderator/member/guest.
- Backup and restore isolated DBs separately; mapping consistency tested.

## Required reporting
For each milestone capture: commit SHA, environment/versions, migrations applied, exact test commands/results, screenshots/logs where appropriate, known risks, rollback/recovery instructions. No inferred PASS.

## Exit criteria for changing stack
Only consider replacing core/framework after POC comparison shows major functionality, cost, performance or security limitations that cannot be remedied acceptably; decision via ADR.
