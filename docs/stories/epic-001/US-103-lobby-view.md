# US-103: Lobby View

## User Story

As a host, I want to see a session lobby with participants so that I know who is ready.

## Acceptance Criteria

- Given I am in a session lobby, when the page loads, then I see session title, join code, and status.
- Given participants join, when lobby updates, then the participant list reflects current members.
- Given I am not authorized for this session, when I open lobby URL, then access is denied or redirected.

## Technical Notes

- Add Inertia lobby page backed by session details payload.
- Include participant list and host marker.
- Polling integration handled in Epic 005; for now support initial render.

## Test Cases

- Happy path: host sees lobby metadata and participant list.
- Failure path: unauthorized access blocked.
- Edge case: empty participant list still renders state.

## Dependencies

- US-101
- US-102

## Estimate

- 3 points.

## Status

- todo

## Progress Notes

- Not started.

## Links

- Epic: `docs/epics/EPIC-001-session-lifecycle.md`
