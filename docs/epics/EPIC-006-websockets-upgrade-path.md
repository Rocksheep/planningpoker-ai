# EPIC-006: WebSockets Upgrade Path (Phase 2)

## Goal

Introduce push-based updates when usage or latency targets exceed polling limits.

## User Value

Teams get instant state updates under heavier concurrency.

## In Scope

- Define trigger metrics for upgrade (for example p95 sync delay).
- Implement real-time events for presence, vote submit, reveal, and round transitions.
- Preserve existing polling as graceful fallback.

## Out of Scope

- Immediate replacement of polling before trigger criteria are met.

## Acceptance Criteria

- Real-time updates are broadcast within target latency.
- Existing polling clients still function.
- Monitoring confirms reduced sync delay in active sessions.

## Notes

- Schedule after MVP validation and initial user feedback.
