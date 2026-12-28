# ADR-0001: Platform and application boundaries
**Status:** Accepted provisionally · **Date:** 2026-12-28

## Context
KhoRepo needs structured repository data, admin workflows and a community forum while supporting shared hosting/VPS and independent upgrades.

## Decision
Use Laravel as core application, Filament as Laravel admin UI, Flarum as separate forum application. Give each application its own schema/database credentials, dependency lock and deployment lifecycle. Integrate only through API/IDs/events. Keep provider features optional and degrade gracefully.

## Consequences
Positive: ownership boundaries, portability and upgrade isolation. Negative: two PHP applications, custom bridge and eventual identity coordination. Shared host/DB remains a common failure domain.

## Follow-up decisions
Exact supported versions, PHP/extensions, DB engine, Flarum API/SSO implementation, deployment host require POC and independent ADRs.
