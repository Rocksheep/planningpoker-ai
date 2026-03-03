# US-102: Join Session by Link or Code

## User Story

As a participant, I want to join an existing session via link or code so that I can enter quickly.

## Acceptance Criteria

- Given a valid open session code, when I submit it, then I am added to the session.
- Given a valid session link, when I open it, then I can join the session.
- Given an invalid code, when I try to join, then I receive a clear error.
- Given a closed session, when I try to join, then join is blocked with a clear message.

## Technical Notes

- Support route by join code and route by direct session identifier.
- Enforce session status check before join.
- Reuse guest identity from cookie for participant display name.

## Test Cases

- Happy path: join by code succeeds.
- Happy path: join by link succeeds.
- Failure path: invalid code rejected.
- Failure path: closed session rejected.

## Dependencies

- US-101
- US-201

## Estimate

- 5 points.

## Status

- todo

## Progress Notes

- Not started.

## Links

- Epic: `docs/epics/EPIC-001-session-lifecycle.md`
