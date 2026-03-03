# US-101: Create Session

## User Story

As a facilitator, I want to create a planning poker session with a title so that I can invite my team.

## Acceptance Criteria

- Given I provide a valid session title, when I submit the create form, then a session is created.
- Given a session is created, when the response is returned, then it includes a join link and short join code.
- Given I create the session, when I enter the room, then I am assigned as host.
- Given I submit an empty or invalid title, when validation runs, then I receive a clear validation error.

## Technical Notes

- Add session creation endpoint and validation request.
- Persist `title`, `join_code`, `status`, and `host` relation.
- Generate unique short uppercase join code.

## Test Cases

- Happy path: valid title creates session and host participant.
- Failure path: missing title returns validation error.
- Edge case: join code collision regenerates code.

## Dependencies

- None.

## Estimate

- 5 points.

## Status

- todo

## Progress Notes

- Not started.

## Links

- Epic: `docs/epics/EPIC-001-session-lifecycle.md`
