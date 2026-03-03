# US-202: Prefill Name from Cookie

## User Story

As a returning guest, I want my display name prefilled from cookie so that I can rejoin quickly.

## Acceptance Criteria

- Given a valid guest cookie exists, when I load the join flow, then the name is prefilled.
- Given no cookie exists, when I load the join flow, then no prefill is shown.
- Given cookie value is malformed, when it is parsed, then fallback behavior is safe.

## Technical Notes

- Implement cookie read helper with sanitization.
- Keep cookie schema versioned for future compatibility.

## Test Cases

- Happy path: valid cookie prefills name.
- Failure path: missing cookie shows empty state.
- Edge case: malformed cookie ignored safely.

## Dependencies

- US-201

## Estimate

- 2 points.

## Status

- done

## Progress Notes

- 2026-03-03: Started implementation.
- 2026-03-03: Added cookie-backed guest identity storage with versioned payload and safe parsing fallback.
- 2026-03-03: Added join page prefill from remembered cookie value.
- 2026-03-03: Added feature tests for valid cookie prefill, missing cookie fallback, malformed cookie fallback, and cookie persistence on submit.
- 2026-03-03: Updated join UX to skip the name form when a remembered name exists, with an option to use a different name.

## Links

- Epic: `docs/epics/EPIC-002-guest-identity-and-cookie-memory.md`
- Controller: `app/Http/Controllers/PokerSessionController.php`
- Service: `app/Services/GuestIdentityStore.php`
- Page: `resources/js/pages/Sessions/Join.vue`
- Tests: `tests/Feature/PokerSession/PrefillGuestNameFromCookieTest.php`
