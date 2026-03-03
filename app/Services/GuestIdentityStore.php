<?php

namespace App\Services;

use Illuminate\Contracts\Session\Session;

class GuestIdentityStore
{
    public function rememberDisplayName(Session $session, string $displayName): void
    {
        $session->put('guest.display_name', trim($displayName));
    }
}
