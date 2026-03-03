# EPIC-005: Live Sync and Presence (Polling MVP)

## Goal

Deliver responsive collaboration using adaptive polling for MVP.

## User Value

Participants can trust room state, presence, and vote progress during a live session.

## In Scope

- Participant list with online presence.
- Voting status indicators (voted/not voted).
- Adaptive polling strategy:
    - Fast polling during active unrevealed rounds.
    - Slower polling in idle/lobby states.
- Lightweight state versioning to avoid unnecessary payloads.
- Reconnect behavior after temporary disconnect.

## Out of Scope

- WebSockets transport in MVP.
- Real-time transport fallback negotiation.

## Acceptance Criteria

- Presence updates during an active round feel near real-time.
- Vote progress updates without full page reload.
- Polling load remains controlled in idle states.
- Clients recover state after refresh or short network interruption.

## Notes

- Use polling intervals tuned for UX first, then optimize with metrics.
