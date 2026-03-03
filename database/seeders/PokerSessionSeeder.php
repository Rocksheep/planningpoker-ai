<?php

namespace Database\Seeders;

use App\Models\PokerSession;
use Illuminate\Database\Seeder;

class PokerSessionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PokerSession::factory()->count(3)->create();
    }
}
