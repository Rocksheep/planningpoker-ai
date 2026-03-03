# US-204: Handle Duplicate Names in Session

## User Story

As a participant, I want duplicate display names handled gracefully so that room participants are distinguishable.

## Acceptance Criteria

- Given a duplicate name joins, when conflict is detected, then final room names are unique.
- Given conflict strategy is applied, when participant list renders, then names are clear and stable.
- Given same participant rejoins, when identity matches existing record, then unnecessary renaming is avoided.

## Technical Notes

- Recommended strategy: append numeric suffix (`Name (2)`).
- Apply conflict resolution within session scope only.

## Test Cases

- Happy path: duplicate name gets deterministic suffix.
- Failure path: repeated collisions still resolve uniquely.
- Edge case: rejoin with same identity keeps assigned resolved name.

## Dependencies

- US-102
- US-201

## Estimate

- 3 points.

## Status

- todo

## Progress Notes

- Not started.

## Links

- Epic: `docs/epics/EPIC-002-guest-identity-and-cookie-memory.md`
