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

- todo

## Progress Notes

- Not started.

## Links

- Epic: `docs/epics/EPIC-002-guest-identity-and-cookie-memory.md`
