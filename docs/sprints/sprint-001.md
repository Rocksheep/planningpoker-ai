# Sprint 001 - Session + Guest Identity MVP

## Sprint Goal

Ship an MVP flow where a host can create and manage a session, and guests can join with remembered identity via cookie.

## Scope

- EPIC-001: Session Lifecycle
- EPIC-002: Guest Identity and Cookie Memory

## Stories

| Story  | Title                             | Points | Status | Notes                     |
| ------ | --------------------------------- | -----: | ------ | ------------------------- |
| US-101 | Create Session                    |      5 | done   | Core backend foundation   |
| US-201 | Enter Guest Name                  |      2 | done   | Identity entry gate       |
| US-202 | Prefill Name from Cookie          |      2 | done   | Fast rejoin UX            |
| US-102 | Join Session by Link or Code      |      5 | done   | Join flow mainline        |
| US-204 | Handle Duplicate Names in Session |      3 | todo   | Session-level uniqueness  |
| US-103 | Lobby View                        |      3 | todo   | Session shell             |
| US-104 | Start and Close Session           |      3 | todo   | Host controls             |
| US-203 | Edit Guest Name                   |      2 | todo   | In-session correction     |
| US-205 | Cookie Security Defaults          |      2 | todo   | Security baseline         |
| US-105 | Refresh Session Context           |      3 | todo   | Resilience and continuity |

Total planned points: 30

## Execution Order

1. US-101
2. US-201
3. US-202
4. US-102
5. US-204
6. US-103
7. US-104
8. US-203
9. US-205
10. US-105

## Definition of Done

- Acceptance criteria met for each completed story.
- Relevant feature tests added and passing.
- Validation and authorization covered for failure paths.
- Story file updated with progress notes and links.

## Progress Cadence

- Start of work: set one story to `in_progress`.
- End of story: set story to `review`, run targeted tests, then mark `done`.
- End of day: update this file with completed stories and blockers.

## Risks and Mitigations

- Join code collisions: enforce unique index and retry generation.
- Name conflict confusion: deterministic suffix strategy in-session.
- Cookie inconsistency: centralize read/write service and tests.

## Blockers

- None currently.

## Latest Update

- 2026-03-03: Completed US-101 with tests passing.
- 2026-03-03: Completed US-201 with tests passing.
- 2026-03-03: Completed US-202 with tests passing.
- 2026-03-03: Completed US-102 with tests passing.
