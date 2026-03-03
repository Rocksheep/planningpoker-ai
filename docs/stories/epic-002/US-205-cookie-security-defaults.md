# US-205: Cookie Security Defaults

## User Story

As a system owner, I want safe cookie defaults so that guest identity handling is secure enough for MVP.

## Acceptance Criteria

- Given guest cookie is set, when response is sent, then cookie includes secure defaults.
- Given app runs over HTTPS, when cookie is set, then `Secure` is enabled.
- Given cross-site risks, when cookie is set, then `SameSite=Lax` is applied.
- Given cookie lifecycle, when set, then expiration matches product decision.

## Technical Notes

- Standardize cookie options in one place.
- Keep naming and structure stable for future upgrades.

## Test Cases

- Happy path: cookie contains expected flags.
- Failure path: invalid cookie payload never persisted.
- Edge case: cookie refresh extends expiration predictably.

## Dependencies

- US-201

## Estimate

- 2 points.

## Status

- todo

## Progress Notes

- Not started.

## Links

- Epic: `docs/epics/EPIC-002-guest-identity-and-cookie-memory.md`
