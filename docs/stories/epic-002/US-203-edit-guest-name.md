# US-203: Edit Guest Name

## User Story

As a guest, I want to edit my display name so that I can correct or update it during the session.

## Acceptance Criteria

- Given I have a remembered name, when I edit and save it, then the new value is persisted.
- Given update succeeds, when I continue, then participant list shows updated name.
- Given update is invalid, when validation fails, then error message is shown.

## Technical Notes

- Add update endpoint for guest identity.
- Update cookie and current participant record together.

## Test Cases

- Happy path: name update persists and reflects in session.
- Failure path: invalid name rejected.
- Edge case: unchanged name remains idempotent.

## Dependencies

- US-201
- US-202

## Estimate

- 2 points.

## Status

- todo

## Progress Notes

- Not started.

## Links

- Epic: `docs/epics/EPIC-002-guest-identity-and-cookie-memory.md`
