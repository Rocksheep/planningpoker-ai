# EPIC-002: Guest Identity and Cookie Memory

## Goal

Allow guest participation without account creation while remembering identity on the same device.

## User Value

Participants can rejoin quickly and are consistently identified in sessions.

## In Scope

- Prompt guest for display name on first visit.
- Validate display name length and allowed characters.
- Store guest identity in a cookie.
- Reuse cookie value as default identity on return.
- Allow guest to change display name.

## Out of Scope

- Password-based guest accounts.
- Cross-device identity sync.

## Acceptance Criteria

- First-time guest must provide a display name before joining.
- Cookie is created and reused on later visits.
- Guest can update display name and cookie is updated.
- Name conflicts in a session are handled gracefully.

## Notes

- Prefer HttpOnly/SameSite safe defaults where possible.
