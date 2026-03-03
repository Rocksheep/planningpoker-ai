<?php

namespace Database\Seeders;

use App\Models\SessionParticipant;
use Illuminate\Database\Seeder;

class SessionParticipantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SessionParticipant::factory()->count(10)->create();
    }
}
