<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGuestNameRequest;
use App\Http\Requests\StoreJoinCodeRequest;
use App\Http\Requests\StorePokerSessionRequest;
use App\Models\PokerSession;
use App\Services\GuestIdentityStore;
use App\Services\PokerSessionCreator;
use App\Services\PokerSessionJoiner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PokerSessionController extends Controller
{
    public function create(): Response
    {
        return Inertia::render('Sessions/Create');
    }

    public function store(StorePokerSessionRequest $request, PokerSessionCreator $creator): RedirectResponse
    {
        $session = $creator->create($request->string('title')->value());

        return to_route('sessions.show', $session);
    }

    public function findByCode(StoreJoinCodeRequest $request): RedirectResponse
    {
        $joinCode = $request->string('join_code')->value();

        $session = PokerSession::query()->where('join_code', $joinCode)->firstOrFail();

        if ($session->status === 'closed') {
            return back()->withErrors([
                'join_code' => 'This session is closed and can no longer be joined.',
            ]);
        }

        return to_route('sessions.join.create', $session);
    }

    public function show(PokerSession $pokerSession): Response
    {
        $hostName = $pokerSession->participants()
            ->where('is_host', true)
            ->value('display_name');

        return Inertia::render('Sessions/Show', [
            'session' => [
                'id' => $pokerSession->id,
                'title' => $pokerSession->title,
                'joinCode' => $pokerSession->join_code,
                'status' => $pokerSession->status,
                'joinLink' => route('sessions.join.create', $pokerSession),
                'hostName' => $hostName,
            ],
        ]);
    }

    public function createGuestJoin(
        PokerSession $pokerSession,
        GuestIdentityStore $identityStore,
        Request $request,
    ): Response|RedirectResponse {
        if ($pokerSession->status === 'closed') {
            return to_route('home')->withErrors([
                'join_code' => 'This session is closed and can no longer be joined.',
            ]);
        }

        return Inertia::render('Sessions/Join', [
            'session' => [
                'title' => $pokerSession->title,
                'joinCode' => $pokerSession->join_code,
                'sessionUrl' => route('sessions.show', $pokerSession),
                'continueUrl' => route('sessions.join.continue', $pokerSession),
                'rememberedDisplayName' => $identityStore->rememberedDisplayNameFromCookie(
                    $request->cookie('planning_poker_guest')
                ),
            ],
        ]);
    }

    public function storeGuestJoin(
        StoreGuestNameRequest $request,
        PokerSession $pokerSession,
        GuestIdentityStore $identityStore,
        PokerSessionJoiner $joiner,
    ): RedirectResponse {
        if ($pokerSession->status === 'closed') {
            return to_route('home')->withErrors([
                'join_code' => 'This session is closed and can no longer be joined.',
            ]);
        }

        $displayName = $request->string('display_name')->value();

        $identityStore->rememberDisplayName($request->string('display_name')->value());
        $joiner->join($pokerSession, $displayName);

        return to_route('sessions.show', $pokerSession);
    }

    public function continueGuestJoin(
        PokerSession $pokerSession,
        GuestIdentityStore $identityStore,
        PokerSessionJoiner $joiner,
        Request $request,
    ): RedirectResponse {
        if ($pokerSession->status === 'closed') {
            return to_route('home')->withErrors([
                'join_code' => 'This session is closed and can no longer be joined.',
            ]);
        }

        $displayName = $identityStore->rememberedDisplayNameFromCookie($request->cookie('planning_poker_guest'));

        if (! is_string($displayName)) {
            return to_route('sessions.join.create', $pokerSession)->withErrors([
                'display_name' => 'Please enter your display name to continue.',
            ]);
        }

        $joiner->join($pokerSession, $displayName);

        return to_route('sessions.show', $pokerSession);
    }
}
