# US-105: Refresh Session Context

## User Story

As a participant, I want my session context to survive page refresh so that I do not lose my place.

## Acceptance Criteria

- Given I am in an open session and refresh, when page reloads, then I remain in the same session.
- Given my guest cookie exists, when I refresh, then I am identified consistently.
- Given session is closed after refresh, when context resolves, then I see a closed-session state.

## Technical Notes

- Resolve participant identity from cookie on each request.
- Re-hydrate session and participant from persisted data.
- Handle missing or stale cookie gracefully.

## Test Cases

- Happy path: refresh keeps participant in room.
- Failure path: missing cookie prompts for identity.
- Edge case: stale participant record is re-created safely.

## Dependencies

- US-102
- US-202

## Estimate

- 3 points.

## Status

- todo

## Progress Notes

- Not started.

## Links

- Epic: `docs/epics/EPIC-001-session-lifecycle.md`
