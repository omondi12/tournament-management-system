<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('matches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team1_id')->constrained('teams')->onDelete('cascade');
            $table->foreignId('team2_id')->constrained('teams')->onDelete('cascade');
            $table->foreignId('team1_player_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('team2_player_id')->nullable()->constrained('users')->onDelete('set null');
            $table->enum('result', ['team1_win', 'team2_win', 'draw', 'pending'])->default('pending');
            $table->integer('team1_score')->default(0);
            $table->integer('team2_score')->default(0);
            $table->dateTime('match_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('matches');
    }
};
