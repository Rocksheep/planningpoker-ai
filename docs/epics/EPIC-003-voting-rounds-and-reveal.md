# EPIC-003: Voting Rounds and Reveal

## Goal

Provide private voting with synchronized reveal during an active round.

## User Value

Teams estimate independently before discussing final consensus.

## In Scope

- Select vote cards from a configured deck (for example Fibonacci).
- Keep votes hidden until host reveals.
- Show who has voted without revealing values.
- Host actions: reveal votes, clear votes, start next round.

## Out of Scope

- Weighted voting or advanced scoring models.
- Anonymous rooms where names are hidden entirely.

## Acceptance Criteria

- Participant can submit and change vote until reveal.
- Vote values remain hidden before reveal for all participants.
- Reveal makes all submitted votes visible at once.
- Reset/next round clears prior hidden selections.

## Notes

- Prevent accidental double-submit inconsistencies.
