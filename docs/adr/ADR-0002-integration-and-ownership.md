# ADR-0002: Data ownership and optional integrations
**Status:** Accepted provisionally · **Date:** 2026-12-28

## Context
Third-party APIs and forum may be unavailable or upgraded independently; imported metadata must not overwrite editorial content.

## Decision
Per-domain system of record; Laravel adapter interfaces/DTOs; async jobs and cached summaries; stable source IDs; independent sync state by object/provider/type. Use outbox when atomic local publish/event delivery is required. Toggle integration execution, never delete historical data on OFF. External infrastructure is managed at provider, not in application toggle.

## Consequences
Requires mapping tables, reconciliation, idempotency and contract tests; avoids direct schema coupling. Do not add broker/microservices until evidence demands them.
