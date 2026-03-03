# EPIC-001: Session Lifecycle

## Goal

Enable a facilitator to create, run, and close a planning poker session.

## User Value

Teams can quickly start estimation sessions without setup friction.

## In Scope

- Create a session with a title and optional agenda item.
- Generate a join link and short join code.
- Join an existing session via link or code.
- Basic host controls: start round, end round, close session.

## Out of Scope

- Multi-project administration.
- Persistent long-term workspace management.

## Acceptance Criteria

- A user can create a session and receive a shareable link.
- A user can join by code or link and enter the lobby.
- Host can start and end rounds; participants see current state.
- Session can be closed, preventing new joins.

## Notes

- Session state must be resilient to page refreshes.
