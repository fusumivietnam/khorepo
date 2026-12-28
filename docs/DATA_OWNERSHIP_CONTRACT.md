# Data Ownership & Sync Contract v1

## Ownership matrix
| Đối tượng | System of record | KhoRepo giữ | Cơ chế |
|---|---|---|---|
| Repository profile | Laravel | UUID/ID nội bộ, tên hiện hành, URL, trạng thái | CRUD + moderation |
| GitHub metadata | GitHub | Snapshot/timestamps/ETag | REST polling, webhooks chỉ nơi được cấp quyền |
| Editorial Vietnamese content | Laravel | Nội dung biên tập và revision | Review/publish |
| Categories/tags/collections | Laravel | Quan hệ many-to-many | CRUD |
| Video file/stream | YouTube | Video ID, URL, metadata đã duyệt | Embed; optional API later |
| Discussions / posts | Flarum | External topic ID, URL, summary cache | Flarum API |
| Forum users / forum roles | Flarum | Mapping nếu được phép | Không direct DB access |
| Infrastructure analytics | Providers | Không cần sao chép mặc định | Console/API tùy nhu cầu |

## Conceptual schema (not migrations)
- `repositories`: `id` PK, `source_provider`, `github_id` nullable unique (scoped to provider), `owner`, `name`, `full_name`, `canonical_url`, `publication_status`, timestamps.
- `repository_source_metadata`: `repository_id`, `provider`, `description`, `stars`, `forks`, `license_key`, `primary_language`, `pushed_at`, `retrieved_at`, `etag`, `raw_json` optional.
- `repository_contents`: `repository_id`, `locale`, `summary`, `body`, `revision`, `review_status`, `editor_id`.
- `categories`, `tags`, `category_repository`, `repository_tag`.
- `repository_attributes`: flexible JSON for rare unindexed properties; hot filters in typed columns or normalized tables.
- `repository_videos`: `repository_id`, `provider`, `external_video_id`, `url`, `review_status`.
- `external_references`: `local_entity_type`, `local_entity_id`, `provider`, `external_id`, `url`; unique by identity pair.
- `integration_sync_states`: `local_entity_type`, `local_entity_id`, `provider`, `sync_type`, `status`, `next_run_at`, `last_success_at`, `last_error_code`, `retry_count`, `etag`.
- `integration_outbox` (when external publishing needed): `event_id`, `type`, `version`, `aggregate_id`, `payload_json`, `status`, `attempts`, `next_attempt_at`, timestamps.

## Invariants
1. Internal `repositories.id` never changes; GitHub ID is stable mapping, `owner/name` may change.
2. Unique `(source_provider, github_id)` where applicable; handle deleted/private/transferred repositories gracefully.
3. GitHub source fields never overwrite `editorial_*` fields.
4. `published` and `sync_failed` may coexist: publication and sync statuses are distinct.
5. Retry cannot create duplicate forum topic: mapping + idempotency key / reconciliation.
6. Events are at-least-once, consumers idempotent; do not assume distributed exactly-once.
7. Store only needed video metadata; do not ingest/host YouTube files.
8. Use domain DTO/schema version, not external SQL table coupling.
9. For external_ref missing or API outage, degrade gracefully, preserve last-known info with timestamp.
10. Retain sync/audit logs by policy; don't log tokens or private user content.

## Conflict policy
- GitHub wins for raw metadata; Laravel editors win for descriptions, taxonomy, editorial assessment.
- Flarum wins for discussion counts/posts, Laravel caches counts only as dated summary.
- `updated_at` across systems is not a trustworthy global ordering mechanism; use per-source timestamp/version.

## Compatibility checks
- Change external API field contract → adapter tests + tolerant parsing.
- Laravel/Flarum major upgrade → separate staging migration, API contract smoke tests, rollback plan.
- Deletion and privacy policies need a separate review before live accounts/UGC.
