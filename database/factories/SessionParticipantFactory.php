<?php

namespace Database\Factories;

use App\Models\PokerSession;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SessionParticipant>
 */
class SessionParticipantFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'poker_session_id' => PokerSession::factory(),
            'display_name' => fake()->firstName(),
            'guest_key' => null,
            'is_host' => false,
        ];
    }
}
