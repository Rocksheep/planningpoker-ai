# US-201: Enter Guest Name

## User Story

As a guest, I want to enter a display name before joining so that others can identify me.

## Acceptance Criteria

- Given I have no remembered identity, when I attempt to join, then I am prompted for display name.
- Given I submit a valid display name, when validation passes, then I can continue joining.
- Given I submit invalid input, when validation fails, then I receive a clear message.

## Technical Notes

- Add guest name form and validation rules.
- Save validated name through identity service.

## Test Cases

- Happy path: valid name accepted.
- Failure path: empty name rejected.
- Edge case: length and allowed character boundaries enforced.

## Dependencies

- None.

## Estimate

- 2 points.

## Status

- done

## Progress Notes

- 2026-03-03: Started implementation.
- 2026-03-03: Added join name page, validation rules, and join submission flow.
- 2026-03-03: Added guest identity service to persist validated display name in session.
- 2026-03-03: Added feature tests for prompt, valid submission, required validation, and invalid characters.

## Links

- Epic: `docs/epics/EPIC-002-guest-identity-and-cookie-memory.md`
- Routes: `routes/web.php`
- Controller: `app/Http/Controllers/PokerSessionController.php`
- Request: `app/Http/Requests/StoreGuestNameRequest.php`
- Service: `app/Services/GuestIdentityStore.php`
- Page: `resources/js/pages/Sessions/Join.vue`
- Tests: `tests/Feature/PokerSession/GuestNameTest.php`
