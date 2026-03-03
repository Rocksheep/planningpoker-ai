<?php

namespace Tests\Feature\PokerSession;

use App\Models\PokerSession;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class GuestNameTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_prompts_the_guest_for_a_display_name_before_joining(): void
    {
        $session = PokerSession::factory()->create();

        $response = $this->get(route('sessions.join.create', $session));

        $response->assertOk();
        $response->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Sessions/Join')
            ->where('session.joinCode', $session->join_code)
            ->where('session.title', $session->title)
            ->where('session.continueUrl', route('sessions.join.continue', $session)));
    }

    public function test_it_accepts_a_valid_guest_display_name_and_allows_join_flow_to_continue(): void
    {
        $session = PokerSession::factory()->create();

        $response = $this->post(route('sessions.join.store', $session), [
            'display_name' => 'Jamie',
        ]);

        $response->assertRedirect(route('sessions.show', $session));
        $response->assertCookie('planning_poker_guest');
    }

    public function test_it_rejects_an_empty_display_name(): void
    {
        $session = PokerSession::factory()->create();

        $response = $this->from(route('sessions.join.create', $session))
            ->post(route('sessions.join.store', $session), [
                'display_name' => '',
            ]);

        $response->assertRedirect(route('sessions.join.create', $session));
        $response->assertSessionHasErrors(['display_name']);
    }

    public function test_it_rejects_invalid_characters_in_display_name(): void
    {
        $session = PokerSession::factory()->create();

        $response = $this->from(route('sessions.join.create', $session))
            ->post(route('sessions.join.store', $session), [
                'display_name' => '<script>',
            ]);

        $response->assertRedirect(route('sessions.join.create', $session));
        $response->assertSessionHasErrors(['display_name']);
    }
}
