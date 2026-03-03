<?php

namespace Tests\Feature\PokerSession;

use App\Models\PokerSession;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class CreateSessionTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_a_session_with_a_host_participant(): void
    {
        $response = $this->post(route('sessions.store'), [
            'title' => 'Sprint Planning',
        ]);

        $session = PokerSession::query()->first();

        $response->assertRedirect(route('sessions.show', $session));

        $this->assertNotNull($session);
        $this->assertSame('Sprint Planning', $session->title);
        $this->assertSame('lobby', $session->status);
        $this->assertSame(6, strlen($session->join_code));

        $this->assertDatabaseHas('session_participants', [
            'poker_session_id' => $session->id,
            'display_name' => 'Facilitator',
            'is_host' => true,
        ]);
    }

    public function test_it_validates_the_session_title(): void
    {
        $response = $this->from(route('home'))->post(route('sessions.store'), [
            'title' => '',
        ]);

        $response->assertRedirect(route('home'));
        $response->assertSessionHasErrors(['title']);
        $this->assertDatabaseCount('poker_sessions', 0);
    }

    public function test_it_generates_a_new_join_code_when_there_is_a_collision(): void
    {
        PokerSession::factory()->create([
            'join_code' => 'ABC123',
        ]);

        $generatedJoinCodes = ['ABC123', 'XYZ789'];

        Str::createRandomStringsUsing(function (int $length) use (&$generatedJoinCodes): string {
            if ($length === 6 && count($generatedJoinCodes) > 0) {
                return array_shift($generatedJoinCodes);
            }

            return str_repeat('A', $length);
        });

        $this->post(route('sessions.store'), [
            'title' => 'Backlog Refinement',
        ]);

        Str::createRandomStringsNormally();

        $this->assertDatabaseHas('poker_sessions', [
            'title' => 'Backlog Refinement',
            'join_code' => 'XYZ789',
        ]);
    }
}
