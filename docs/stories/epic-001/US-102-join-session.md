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

- done

## Progress Notes

- 2026-03-03: Started implementation.
- 2026-03-03: Added join-by-code route and validation on the home page.
- 2026-03-03: Added closed-session checks for join-by-code and join-via-link flows with clear user-facing errors.
- 2026-03-03: Added participant creation when guests join by submitted name or remembered cookie name.
- 2026-03-03: Added feature tests for join by code, invalid code, closed sessions, and join via link.

## Links

- Epic: `docs/epics/EPIC-001-session-lifecycle.md`
- Routes: `routes/web.php`
- Controller: `app/Http/Controllers/PokerSessionController.php`
- Request: `app/Http/Requests/StoreJoinCodeRequest.php`
- Service: `app/Services/PokerSessionJoiner.php`
- Pages: `resources/js/pages/Sessions/Create.vue`, `resources/js/pages/Sessions/Join.vue`
- Tests: `tests/Feature/PokerSession/JoinSessionTest.php`
