<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGuestNameRequest;
use App\Http\Requests\StorePokerSessionRequest;
use App\Models\PokerSession;
use App\Services\GuestIdentityStore;
use App\Services\PokerSessionCreator;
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

    public function createGuestJoin(PokerSession $pokerSession, GuestIdentityStore $identityStore, Request $request): Response
    {
        return Inertia::render('Sessions/Join', [
            'session' => [
                'title' => $pokerSession->title,
                'joinCode' => $pokerSession->join_code,
                'sessionUrl' => route('sessions.show', $pokerSession),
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
    ): RedirectResponse {
        $identityStore->rememberDisplayName($request->string('display_name')->value());

        return to_route('sessions.show', $pokerSession);
    }
}
