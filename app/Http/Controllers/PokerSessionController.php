<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePokerSessionRequest;
use App\Models\PokerSession;
use App\Services\PokerSessionCreator;
use Illuminate\Http\RedirectResponse;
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
                'joinLink' => route('sessions.show', $pokerSession),
                'hostName' => $hostName,
            ],
        ]);
    }
}
