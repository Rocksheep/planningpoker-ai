<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('poker_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('title', 120);
            $table->string('join_code', 6)->unique();
            $table->string('status', 20)->default('lobby');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('poker_sessions');
    }
};
