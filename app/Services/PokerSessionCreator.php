<?php

namespace App\Services;

use App\Models\PokerSession;
use Illuminate\Support\Str;

class PokerSessionCreator
{
    public function create(string $title): PokerSession
    {
        $session = PokerSession::query()->create([
            'title' => trim($title),
            'join_code' => $this->generateUniqueJoinCode(),
            'status' => 'lobby',
        ]);

        $session->participants()->create([
            'display_name' => 'Facilitator',
            'is_host' => true,
        ]);

        return $session;
    }

    private function generateUniqueJoinCode(): string
    {
        do {
            $joinCode = Str::upper(Str::random(6));
        } while (PokerSession::query()->where('join_code', $joinCode)->exists());

        return $joinCode;
    }
}
