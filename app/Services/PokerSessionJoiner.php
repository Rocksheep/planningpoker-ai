<?php

namespace App\Services;

use App\Models\PokerSession;

class PokerSessionJoiner
{
    public function join(PokerSession $session, string $displayName): void
    {
        $session->participants()->create([
            'display_name' => trim($displayName),
            'is_host' => false,
        ]);
    }
}
