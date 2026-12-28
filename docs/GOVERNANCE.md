# Governance & Management Operating Model

## Operating principle
**Central policy / distributed execution**: owner sets product/security policy, Filament governs KhoRepo data and integrations, Flarum moderators govern forum content, provider dashboards govern external infrastructure.

## Roles (one person may hold several)
| Role | Can do | Cannot assume |
|---|---|---|
| Owner | Scope, budget, major changes, approve production release | That review == successful deployment |
| System Admin | Hosting, backups, integration config, secrets, incident handling | Editorial ownership of all content |
| Editor | Draft/edit/publish approved repository content | Flarum admin/root credentials |
| Moderator | Approve submissions, review reports; separate forum rights | Global config or DB access |
| Contributor | Submit repo/video/correction | Direct publish or delete |
| Member/Guest | Browse, discuss as permitted, report | Admin rights |

## Change management
- Issue/change request → impact review → small PR → automated checks → staging smoke → approval → manual deployment → monitoring.
- ADR mandatory for framework/provider switch, new paid service, cross-application identity model, data ownership change, major schema change or new persistent infra.
- Never share core/framework database ownership.
- Keep decision register and changes in Git, use reviewable diffs; add evidence to release notes.

## Product/content moderation
- Submissions remain untrusted until validation/review; separate report/appeal path.
- Source attribution, editorial timestamp, anti-spam, rate limits and abuse reporting.
- Publish only useful repository information, not auto-generated thin pages.

## Decision status
- `ACCEPTED (TEMPORARY)`: Laravel + Filament + Flarum; integration ON/OFF profile.
- `ACCEPTED`: GitHub repository `fusumivietnam/khorepo` remains Public; no secrets or private data in Git.
- `PROPOSED`: MariaDB vs MySQL primary; exact versions; runtime deployment shape; community SSO; notification mail service; search upgrade threshold.
- `NOT IMPLEMENTED`: user account linking, live integration module manager, provider credentials, forum topic bridge.
