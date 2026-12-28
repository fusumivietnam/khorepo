# Architecture — Modular Core + Independent Forum
**Status:** Designed, not validated by runtime.

```mermaid
flowchart TB
  B[Browser / Search / Social] --> L[Laravel Public UI]
  B --> F[Flarum Forum]
  L --> A[Filament Admin]
  L --> C[(KhoRepo DB)]
  F --> D[(Flarum DB)]
  L --> I[Integration Contracts + Adapters]
  I --> G[GitHub API]
  I --> Y[YouTube Embed]
  I <-->|Versioned API / IDs| F
  L --> Q[Queue + Scheduler]
  Q --> I
  E[External infrastructure: Cloudflare / UptimeRobot] -.-> L
  E -.-> F
```

## Boundaries
- Laravel sở hữu repository, editorial, taxonomy, collections, moderation queue, provider mapping, sync state.
- Filament là UI quản trị **trong Laravel**; không phải service độc lập.
- Flarum sở hữu discussions/posts/forum membership/moderation và schema riêng; không cross-DB joins / foreign keys.
- GitHub sở hữu raw source metadata; YouTube sở hữu video; external telemetry không được coi là core DB.
- Cùng máy chủ / cùng MariaDB service = vẫn là shared-failure domain; tách logical DB không bảo đảm HA.

## Deployment evolution
1. Local/staging: hai app, hai database credentials, deploy thủ công, cron/queue kiểm soát.
2. Hosting/VPS: domain/subdomain, docroot PHP đúng chuẩn, HTTPS, isolated permissions, secret env, isolated uploads.
3. Khi có lý do đo được: tách runtime / DB infrastructure; không tự động thiết kế HA quá sớm.

## Integration reliability
- REST/HTTP APIs, validated DTOs, versioned contracts, retries có giới hạn, backoff + jitter, provider timeouts, audit logs, idempotency.
- Sự kiện sau publish dùng outbox nếu cần đảm bảo transaction + dispatch; không làm API external trong DB transaction.
- Summary cache từ Flarum có TTL và last_synced_at; nếu forum lỗi vẫn đọc kho repo.
- Failed GitHub sync không ảnh hưởng editorial content; mỗi provider/type/repo sync độc lập.

## Identity
- MVP: Laravel và Flarum identities riêng, có thể cùng hỗ trợ GitHub login nhưng **không tự coi là cùng tài khoản**.
- SSO/OIDC chỉ sau ADR, kiểm tra login/logout, mapping IDs, khóa tài khoản, recovery, provider outage. Không dùng chung bảng users hoặc session.

## API contracts
- Public API tương lai versioned (e.g. `/api/v1/`), chưa bật mặc định.
- Integration adapters: `RepositoryMetadataProvider`, `DiscussionProvider`, `VideoProvider` khi có use case thật.
- Provider status: installed / configured / enabled / healthy độc lập.
