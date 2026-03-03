<?php

namespace App\Services;

use Illuminate\Contracts\Cookie\QueueingFactory;
use Illuminate\Http\Request;

class GuestIdentityStore
{
    private const COOKIE_NAME = 'planning_poker_guest';

    public function __construct(private QueueingFactory $cookies) {}

    public function rememberDisplayName(string $displayName): void
    {
        $payload = [
            'v' => 1,
            'display_name' => trim($displayName),
        ];

        $monthInMinutes = 60 * 24 * 30;

        $this->cookies->queue(cookie()->make(
            self::COOKIE_NAME,
            json_encode($payload, JSON_THROW_ON_ERROR),
            $monthInMinutes,
            secure: true,
            sameSite: 'lax',
        ));
    }

    public function rememberedDisplayName(Request $request): ?string
    {
        $rawCookie = $request->cookie(self::COOKIE_NAME);

        if (! is_string($rawCookie) || $rawCookie === '') {
            return null;
        }

        try {
            $payload = json_decode($rawCookie, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            return null;
        }

        if (! is_array($payload)) {
            return null;
        }

        if (($payload['v'] ?? null) !== 1) {
            return null;
        }

        $displayName = $payload['display_name'] ?? null;

        if (! is_string($displayName)) {
            return null;
        }

        $trimmedDisplayName = trim($displayName);

        return $trimmedDisplayName === '' ? null : $trimmedDisplayName;
    }
}
