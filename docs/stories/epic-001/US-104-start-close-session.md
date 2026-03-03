# US-104: Start and Close Session

## User Story

As a host, I want to start and close a session so that I can control participation timing.

## Acceptance Criteria

- Given I am host in lobby state, when I start session, then session state changes to active.
- Given session is active, when host closes session, then status changes to closed.
- Given session is closed, when a guest attempts to join, then join is denied.
- Given a non-host attempts host actions, when action is submitted, then it is rejected.

## Technical Notes

- Add host-only actions and authorization checks.
- Add status transition guard rules.
- Expose updated state to session page.

## Test Cases

- Happy path: host starts and closes session.
- Failure path: participant cannot start or close.
- Edge case: repeated close request remains idempotent.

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
