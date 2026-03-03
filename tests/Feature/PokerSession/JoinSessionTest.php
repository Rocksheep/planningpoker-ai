<?php

namespace Tests\Feature\PokerSession;

use App\Models\PokerSession;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JoinSessionTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_joins_an_open_session_by_code(): void
    {
        $session = PokerSession::factory()->create([
            'join_code' => 'ABC123',
            'status' => 'lobby',
        ]);

        $response = $this->post(route('sessions.join.find'), [
            'join_code' => 'abc123',
        ]);

        $response->assertRedirect(route('sessions.join.create', $session));
    }

    public function test_it_returns_a_clear_error_when_join_code_is_invalid(): void
    {
        $response = $this->from(route('home'))->post(route('sessions.join.find'), [
            'join_code' => 'ZZZ999',
        ]);

        $response->assertRedirect(route('home'));
        $response->assertSessionHasErrors(['join_code']);
    }

    public function test_it_blocks_join_by_code_for_closed_sessions(): void
    {
        PokerSession::factory()->create([
            'join_code' => 'ABC123',
            'status' => 'closed',
        ]);

        $response = $this->from(route('home'))->post(route('sessions.join.find'), [
            'join_code' => 'ABC123',
        ]);

        $response->assertRedirect(route('home'));
        $response->assertSessionHasErrors(['join_code']);
    }

    public function test_it_allows_joining_via_link_with_display_name_submission(): void
    {
        $session = PokerSession::factory()->create([
            'status' => 'lobby',
        ]);

        $response = $this->post(route('sessions.join.store', $session), [
            'display_name' => 'Jamie',
        ]);

        $response->assertRedirect(route('sessions.show', $session));

        $this->assertDatabaseHas('session_participants', [
            'poker_session_id' => $session->id,
            'display_name' => 'Jamie',
            'is_host' => false,
        ]);
    }

    public function test_it_blocks_joining_via_link_for_closed_session(): void
    {
        $session = PokerSession::factory()->create([
            'status' => 'closed',
        ]);

        $response = $this->from(route('sessions.join.create', $session))
            ->post(route('sessions.join.store', $session), [
                'display_name' => 'Jamie',
            ]);

        $response->assertRedirect(route('home'));
        $response->assertSessionHasErrors(['join_code']);

        $this->assertDatabaseMissing('session_participants', [
            'poker_session_id' => $session->id,
            'display_name' => 'Jamie',
        ]);
    }

    public function test_it_redirects_to_home_when_opening_closed_session_join_link(): void
    {
        $session = PokerSession::factory()->create([
            'status' => 'closed',
        ]);

        $response = $this->from(route('home'))->get(route('sessions.join.create', $session));

        $response->assertRedirect(route('home'));
        $response->assertSessionHasErrors(['join_code']);
    }
}
