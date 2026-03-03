<?php

namespace Tests\Feature\PokerSession;

use App\Models\PokerSession;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class PrefillGuestNameFromCookieTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_prefills_display_name_when_valid_cookie_exists(): void
    {
        $session = PokerSession::factory()->create();

        $response = $this->withCookie('planning_poker_guest', json_encode([
            'v' => 1,
            'display_name' => 'Jamie',
        ], JSON_THROW_ON_ERROR))->get(route('sessions.join.create', $session));

        $response->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Sessions/Join')
            ->where('session.rememberedDisplayName', 'Jamie'));
    }

    public function test_it_uses_empty_prefill_when_cookie_is_missing(): void
    {
        $session = PokerSession::factory()->create();

        $response = $this->get(route('sessions.join.create', $session));

        $response->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Sessions/Join')
            ->where('session.rememberedDisplayName', null));
    }

    public function test_it_ignores_malformed_cookie_values_safely(): void
    {
        $session = PokerSession::factory()->create();

        $response = $this->withCookie('planning_poker_guest', '{bad-json')->get(route('sessions.join.create', $session));

        $response->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Sessions/Join')
            ->where('session.rememberedDisplayName', null));
    }

    public function test_it_stores_guest_display_name_in_cookie_on_submit(): void
    {
        $session = PokerSession::factory()->create();

        $response = $this->post(route('sessions.join.store', $session), [
            'display_name' => 'Jamie',
        ]);

        $response->assertRedirect(route('sessions.show', $session));
        $response->assertCookie('planning_poker_guest');
    }

    public function test_it_allows_continuing_with_remembered_name_and_adds_participant(): void
    {
        $session = PokerSession::factory()->create();

        $response = $this->withCookie('planning_poker_guest', json_encode([
            'v' => 1,
            'display_name' => 'Jamie',
        ], JSON_THROW_ON_ERROR))->post(route('sessions.join.continue', $session));

        $response->assertRedirect(route('sessions.show', $session));

        $this->assertDatabaseHas('session_participants', [
            'poker_session_id' => $session->id,
            'display_name' => 'Jamie',
            'is_host' => false,
        ]);
    }
}
