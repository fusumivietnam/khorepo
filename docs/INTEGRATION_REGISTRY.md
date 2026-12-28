# Integration Profile v1.0 — User-selected configuration
**Date:** 2026-12-28. **Meaning:** `ON/OFF` = target policy, not live provider connection.

| Provider | Target | Category | Control | Disable behavior |
|---|---|---|---|---|
| GitHub REST API | **ON** | Data adapter | Laravel admin toggle | Stop new sync; keep cached metadata |
| Cloudflare DNS/CDN | **ON** | External infra | Provider dashboard / DNS | Change only via controlled infra change |
| Cloudflare Turnstile | **ON** | Anti-spam | Per-form feature + server validation | Preserve rate limiting/fallback controls |
| Google Search Console | **ON** | External SEO | Verify property & sitemap; API optional | Reporting integration off ≠ search indexing off |
| Cloudflare Web Analytics | **ON** | Analytics | Script/config per app | Stop injecting tracking where controlled |
| UptimeRobot Free | **ON** | External monitor | Provider dashboard | Alerting controlled externally |
| YouTube Embed | **ON** | Media embed | Laravel toggle | Hide embeds, retain video references |
| Brevo Email | **OFF** | Mail transport | Laravel Mail configuration | Do not drop queued email; configure alternate transactional mail before public signup |
| Cloudflare R2 | **OFF** | Object storage | Laravel Filesystem | No live provider switch until copy/verify/migration |

## Implementation levels
- **Config-only:** Cloudflare DNS/CDN, Search Console property, UptimeRobot checks.
- **Small Laravel integration:** Turnstile validation; Analytics snippet; YouTube embed component.
- **Dedicated adapter+jobs:** GitHub sync (rate limit, conditional requests, reconciliation).
- **Framework driver, disabled by policy:** Brevo mail; R2 storage.
- **Flarum separate:** Enable Turnstile/analytics only through Flarum-compatible configuration or vetted extensions, not by writing its DB.

## Registry state machine
`installed` / `configured` / `enabled` / `healthy` are independent facts. ON without credentials is still `not_configured`. Restart/redeploy may be needed for cached Laravel config. Disable must not uninstall code or delete data.

## Operational guardrails
- Secrets in environment/secret store (not committed); use least privilege, rotate and redact logs.
- External API timeout, retry limit, quota budget, backoff, monitoring and fallback.
- Admin toggle must be audited; security-critical toggles require approved fallback.
- No production DNS change, billing action or token setup through a UI toggle without infrastructure authorization.
