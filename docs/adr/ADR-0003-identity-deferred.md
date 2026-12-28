# ADR-0003: Identity integration is deferred
**Status:** Proposed baseline · **Date:** 2026-12-28

## Context
Flarum and Laravel have separate user stores; premature shared sessions or DB is fragile. A shared GitHub login button does not automatically link accounts.

## Decision
MVP keeps identities independently managed. SSO/OIDC is deferred pending explicit user experience requirements and compatibility POC. Forum roles stay managed by forum.

## Consequences
Initial users may sign in separately; avoid silent account joining. Need plan for verified account linking, logout, recovery, account deletion and moderator privileges before SSO.
